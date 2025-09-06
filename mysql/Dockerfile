FROM mysql:latest

ENV MYSQL_ROOT_PASSWORD=root \
    MYSQL_DATABASE=wordpress \
    MYSQL_USER=isidora \
    MYSQL_PASSWORD=lozinka

VOLUME ["/var/lib/mysql"]

EXPOSE 3306

HEALTHCHECK --interval=10s --timeout=3s --retries=10 \
    CMD mysqladmin ping -h 127.0.0.1 -proot || exit 1
