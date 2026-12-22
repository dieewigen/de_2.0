cd /var/www/html/tickler/

day=$(date "+%Y_%m%d")
ts=$(date "+%Y_%m%d_%H%M")
mkdir -p "/var/log/de/$day"
php kt.php        > "/var/log/de/$day/kt_${ts}.txt"
php wt.php        > "/var/log/de/$day/wt_${ts}.txt"
