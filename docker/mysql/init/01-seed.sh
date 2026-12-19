#!/bin/bash
set -eo pipefail

export MYSQL_PWD="${MYSQL_ROOT_PASSWORD}"
seed_mysql=(mysql --protocol=socket --socket="${SOCKET:-/var/run/mysqld/mysqld.sock}" -uroot "${MYSQL_DATABASE}")

echo "seed: importing jsglguudhosting_mdb.sql"
# The hosting export only contains empty stored-procedure stubs; real procedures come from app/database/procedure.
sed '/^DELIMITER \$\$/,/^DELIMITER ;/d' /seed/jsglguudhosting_mdb.sql | "${seed_mysql[@]}"

for seed_file in /seed/procedure/*.sql; do
	echo "seed: $(basename "$seed_file")"
	{ echo 'DELIMITER //'; cat "$seed_file"; printf '\n//\n'; } | "${seed_mysql[@]}"
done

unset MYSQL_PWD
