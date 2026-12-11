# Jamin on NixOS, instead of Wamp.
#
#   nix develop        enter the shell (or `direnv allow` once, via .envrc)
#   db-start           start MySQL on 127.0.0.1:3306, data in ./.dev
#   db-stop            stop MySQL
#   db-reset           create the opdracht1_jamin database and run migrate:fresh --seed (wipes all data)
#   db-import <file>   run any SQL file as root against opdracht1_jamin
#   composer dev       run the app (artisan serve + queue + vite) on http://127.0.0.1:8000
#
# First time: composer install, npm install, cp .env.example .env, php artisan key:generate,
# db-start, db-reset. Only one project can run MySQL on port 3306 at a time.
{
  description = "Jamin dev shell: PHP 8.5, Composer, Node and MySQL 8.4";

  inputs.nixpkgs.url = "github:NixOS/nixpkgs/nixos-unstable";

  outputs = { self, nixpkgs }:
    let
      systems = [ "x86_64-linux" "aarch64-linux" "x86_64-darwin" "aarch64-darwin" ];
      forAllSystems = f: nixpkgs.lib.genAttrs systems (system: f nixpkgs.legacyPackages.${system});
    in
    {
      devShells = forAllSystems (pkgs:
        let
          php = pkgs.php85.buildEnv {
            extraConfig = ''
              memory_limit = 512M
            '';
          };
          mysql = pkgs.mysql84;
          dbName = "opdracht1_jamin";

          # All MySQL state lives in ./.dev (gitignored). The server only listens on 127.0.0.1:3306.
          dbEnv = ''
            ROOT="$(git rev-parse --show-toplevel 2>/dev/null || pwd)"
            DEV="$ROOT/.dev"
            DATA="$DEV/mysql"
            SOCK="$DEV/mysql.sock"
            PIDFILE="$DEV/mysql.pid"
            LOG="$DEV/mysql.log"
          '';

          mkScript = name: runtimeInputs: text: pkgs.writeShellApplication {
            inherit name runtimeInputs;
            excludeShellChecks = [ "SC2034" ]; # not every script uses every dbEnv var
            text = dbEnv + text;
          };

          db-start = mkScript "db-start" [ mysql pkgs.git pkgs.coreutils ] ''
            mkdir -p "$DEV"
            if [ -f "$PIDFILE" ] && kill -0 "$(cat "$PIDFILE")" 2>/dev/null; then
              echo "MySQL draait al (pid $(cat "$PIDFILE"))."
              exit 0
            fi
            if [ ! -d "$DATA/mysql" ]; then
              echo "MySQL data map aanmaken in $DATA ..."
              mysqld --initialize-insecure --datadir="$DATA" --log-error="$LOG"
              fresh=1
            fi
            mysqld --daemonize \
              --datadir="$DATA" \
              --socket="$SOCK" \
              --pid-file="$PIDFILE" \
              --log-error="$LOG" \
              --bind-address=127.0.0.1 \
              --port=3306 \
              --mysqlx=OFF
            for _ in $(seq 1 30); do
              mysqladmin --socket="$SOCK" -uroot ping >/dev/null 2>&1 && break
              sleep 0.5
            done
            if [ "''${fresh:-0}" = 1 ]; then
              # .env connects as root without a password over 127.0.0.1, like Wamp.
              mysql --socket="$SOCK" -uroot -e "CREATE USER IF NOT EXISTS 'root'@'127.0.0.1' IDENTIFIED BY '''; GRANT ALL ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION;"
              echo "Nieuwe database: draai 'db-reset' voor tabellen en testdata."
            fi
            echo "MySQL draait op 127.0.0.1:3306 (log: $LOG)."
          '';

          db-stop = mkScript "db-stop" [ mysql pkgs.git ] ''
            if mysqladmin --socket="$SOCK" -uroot shutdown 2>/dev/null; then
              echo "MySQL gestopt."
            else
              echo "MySQL draaide niet."
            fi
          '';

          db-import = mkScript "db-import" [ mysql pkgs.git ] ''
            if [ $# -ne 1 ]; then
              echo "Gebruik: db-import <bestand>.sql" >&2
              exit 1
            fi
            mysql --socket="$SOCK" -uroot ${dbName} < "$1"
            echo "$1 geimporteerd."
          '';

          db-reset = mkScript "db-reset" [ mysql php pkgs.git ] ''
            mysql --socket="$SOCK" -uroot -e "CREATE DATABASE IF NOT EXISTS ${dbName} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
            cd "$ROOT"
            php artisan migrate:fresh --seed --force
          '';
        in
        {
          default = pkgs.mkShell {
            packages = [
              php
              php.packages.composer
              pkgs.nodejs
              mysql
              db-start
              db-stop
              db-import
              db-reset
            ];

            shellHook = ''
              # Lets a plain `mysql -uroot` reach the local server.
              export MYSQL_UNIX_PORT="$(git rev-parse --show-toplevel 2>/dev/null || pwd)/.dev/mysql.sock"
              echo "Jamin: db-start | db-reset | db-import <file> | db-stop | composer dev"
            '';
          };
        });
    };
}
