# Administración de Servidores — Unidad 4 (`redcorp.local`)

Repositorio de archivos de configuración y scripts correspondientes a las prácticas de la **Unidad 4** de **Administración de Servidores**. El proyecto implementa una infraestructura de servicios corporativos sobre Ubuntu Server para el dominio **`redcorp.local`** en la red **`192.168.50.0/24`**.

---

## Arquitectura y Plan de Direccionamiento

| Parámetro | Valor |
| :--- | :--- |
| **Dominio corporativo** | `redcorp.local` |
| **Subred** | `192.168.50.0/24` (`255.255.255.0`) |
| **Puerta de enlace (Gateway)** | `192.168.50.1` |
| **Servidor de infraestructura** | `srv-infra.redcorp.local` (`192.168.50.10`) |
| **Rango reservado (exclusiones)** | `192.168.50.1` – `192.168.50.49` |
| **Pool DHCP dinámico** | `192.168.50.50` – `192.168.50.150` |
| **Cliente con reserva estática** | `pc-zorin.redcorp.local` (`192.168.50.100`, MAC `00:50:56:2a:c0:b2`) |

---

## Estructura del Repositorio

```text
Unidad_4/
├── Tarea_4.1/                  # Servicios DHCP (ISC DHCP) y DNS (BIND9)
│   ├── dhcpd.conf
│   ├── named.conf
│   ├── named.conf.options
│   ├── named.conf.local
│   ├── db.redcorp.local
│   └── db.rev
├── Tarea_4.2/                  # Servidor Web (Apache/PHP/MariaDB + HTTPS) y FTP/SFTP
│   ├── redcorp.local.conf
│   ├── redcorp.local.crt
│   ├── redcorp.local.key
│   ├── index.php
│   ├── vsftpd.conf
│   ├── sshd_config_sftp.conf
│   └── db.redcorp.local
├── Tarea_4.3/                  # Servidor de Correo Seguro (Postfix + Dovecot)
│   ├── main.cf
│   ├── master.cf
│   ├── dovecot.conf
│   ├── setup_mailboxes.sh
│   └── db.redcorp.local
└── README.md
```

---

## Contenido por Tarea

### Tarea 4.1 — Servicios de Red (DHCP y DNS)

Configuración de direccionamiento automático con **ISC DHCP Server** y resolución de nombres autoritativa (directa e inversa) con **BIND9**.

| Archivo | Ruta en el servidor | Descripción |
| :--- | :--- | :--- |
| `Tarea_4.1/dhcpd.conf` | `/etc/dhcp/dhcpd.conf` | Servidor DHCP autoritativo para `192.168.50.0/24`, pool `.50`–`.150`, concesión de 1 h (máx. 2 h) y reserva estática por MAC para `pc-zorin`. |
| `Tarea_4.1/named.conf` | `/etc/bind/named.conf` | Archivo principal de BIND9 que incluye opciones, zonas locales y zonas por defecto. |
| `Tarea_4.1/named.conf.options` | `/etc/bind/named.conf.options` | Consultas recursivas restringidas a `localhost` y `192.168.50.0/24`, forwarders `8.8.8.8` y `1.1.1.1`, escucha IPv4 en `127.0.0.1` y `192.168.50.10`. |
| `Tarea_4.1/named.conf.local` | `/etc/bind/named.conf.local` | Declaración de las zonas maestras `redcorp.local` y `50.168.192.in-addr.arpa`. |
| `Tarea_4.1/db.redcorp.local` | `/etc/bind/db.redcorp.local` | Zona directa con registros `NS`, `MX` (`mail`), `A` (`srv-infra`, `ns1`, `mail`, `pc-zorin`) y `CNAME` (`www`, `intranet`, `ftp`). |
| `Tarea_4.1/db.rev` | `/etc/bind/db.rev` | Zona inversa con registros `PTR` para `192.168.50.10` (`srv-infra`) y `192.168.50.100` (`pc-zorin`). |

---

### Tarea 4.2 — Servidor Web Seguro (LAMP + HTTPS) y Transferencia de Archivos (FTP / SFTP)

Implementación del portal web corporativo con **Apache2**, **PHP**, **MariaDB** y certificado **TLS/SSL**, además de servicios de transferencia de archivos mediante **vsftpd** y **OpenSSH SFTP**.

| Archivo | Ruta en el servidor | Descripción |
| :--- | :--- | :--- |
| `Tarea_4.2/redcorp.local.conf` | `/etc/apache2/sites-available/redcorp.local.conf` | VirtualHost para `www.redcorp.local` y `redcorp.local`: redirección permanente de HTTP (`80`) a HTTPS (`443`) y configuración TLS. |
| `Tarea_4.2/redcorp.local.crt` | `/etc/ssl/certs/redcorp.local.crt` | Certificado SSL/TLS autofirmado para el dominio. |
| `Tarea_4.2/redcorp.local.key` | `/etc/ssl/private/redcorp.local.key` | Clave privada SSL/TLS correspondiente al certificado. |
| `Tarea_4.2/index.php` | `/var/www/redcorp.local/index.php` | Página dinámica en PHP que valida la conexión PDO a la base de datos MariaDB `redcorp_web` y lista la tabla `visitas`. |
| `Tarea_4.2/vsftpd.conf` | `/etc/vsftpd.conf` | Servidor FTP sin acceso anónimo, usuarios locales habilitados y enjaulados con `chroot_local_user=YES`. |
| `Tarea_4.2/sshd_config_sftp.conf` | `/etc/ssh/sshd_config.d/sftp.conf` | Regla `Match User usuarioftp` con `ChrootDirectory /srv/sftp/%u`, `ForceCommand internal-sftp` y reenvío TCP/X11 deshabilitado. |
| `Tarea_4.2/db.redcorp.local` | `/etc/bind/db.redcorp.local` | Zona DNS con alias `www` y `ftp` apuntando a `srv-infra.redcorp.local`. |

---

### Tarea 4.3 — Servidor de Correo Electrónico Seguro (Postfix + Dovecot)

Despliegue de mensajería interna para `@redcorp.local` usando **Postfix** (SMTP/Submission), **Dovecot** (IMAP/IMAPS y autenticación SASL) y formato de buzón **Maildir**.

| Archivo | Ruta en el servidor | Descripción |
| :--- | :--- | :--- |
| `Tarea_4.3/main.cf` | `/etc/postfix/main.cf` | Configuración principal de Postfix (`mail.redcorp.local`), buzones `Maildir/`, TLS habilitado (`smtpd_tls_auth_only = yes`), SASL mediante Dovecot y protección contra *open relay*. |
| `Tarea_4.3/master.cf` | `/etc/postfix/master.cf` | Habilita `smtp` (25) y `submission` (587) exigiendo cifrado TLS (`smtpd_tls_security_level=encrypt`) y autenticación SASL. |
| `Tarea_4.3/dovecot.conf` | `/etc/dovecot/dovecot.conf` | Servidor IMAP con TLS obligatorio (`TLSv1.2+`), puertos `143` (STARTTLS) y `993` (IMAPS), `maildir:~/Maildir`, autenticación PAM/passwd y socket SASL `/var/spool/postfix/private/auth`. |
| `Tarea_4.3/setup_mailboxes.sh` | Script de ejecución local | Aprovisiona las cuentas `usuario1` y `usuario2` junto con sus directorios `~/Maildir/{cur,new,tmp}` y permisos `700`. |
| `Tarea_4.3/db.redcorp.local` | `/etc/bind/db.redcorp.local` | Zona DNS actualizada (Serial `3`) con registro `MX 10 mail.redcorp.local.` y política SPF (`v=spf1 a mx ip4:192.168.50.10 ~all`). |

---

## Resumen de Servicios y Puertos

| Servicio | Software | Puerto(s) | Protocolo / Seguridad |
| :--- | :--- | :--- | :--- |
| DHCP | `isc-dhcp-server` | `67/UDP`, `68/UDP` | Autoritativo en `192.168.50.0/24` |
| DNS | `bind9` | `53/UDP`, `53/TCP` | Recursión restringida a LAN |
| Web HTTP / HTTPS | `apache2` + `php` + `mariadb` | `80/TCP`, `443/TCP` | Redirección permanente a HTTPS (TLS) |
| FTP | `vsftpd` | `20/TCP`, `21/TCP` | Usuarios locales con Chroot |
| SFTP | `openssh-server` | `22/TCP` | `internal-sftp` con Chroot (`usuarioftp`) |
| Correo saliente (SMTP) | `postfix` | `25/TCP`, `587/TCP` | STARTTLS + SASL obligatorio en Submission |
| Correo entrante (IMAP) | `dovecot` | `143/TCP`, `993/TCP` | STARTTLS (143) / IMAPS TLSv1.2+ (993) |

---

## Verificación Rápida de Configuraciones

Una vez copiados los archivos en sus rutas correspondientes en el servidor Ubuntu, se pueden validar los servicios con los siguientes comandos:

```bash
# Validar DHCP y DNS (Tarea 4.1)
sudo dhcpd -t -cf /etc/dhcp/dhcpd.conf
sudo named-checkconf
sudo named-checkzone redcorp.local /etc/bind/db.redcorp.local
sudo named-checkzone 50.168.192.in-addr.arpa /etc/bind/db.rev
dig @192.168.50.10 www.redcorp.local
dig @192.168.50.10 -x 192.168.50.10

# Validar Apache, FTP y SFTP (Tarea 4.2)
sudo apache2ctl configtest
curl -kI https://www.redcorp.local
sudo sshd -t

# Aprovisionar buzones y validar Postfix/Dovecot (Tarea 4.3)
sudo bash Tarea_4.3/setup_mailboxes.sh
sudo postfix check
sudo doveconf -n
dig @192.168.50.10 redcorp.local MX
dig @192.168.50.10 redcorp.local TXT
```

---

> **Nota de seguridad:** Las contraseñas de prueba (`WebPass123!`, `CorreoPass123!`) y la clave privada (`redcorp.local.key`) incluidas en este repositorio tienen fines estrictamente académicos y de laboratorio. No deben reutilizarse en entornos de producción.
