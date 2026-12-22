cd /var/www/html/tickler/

day=$(date "+%Y_%m%d")
ts=$(date "+%Y_%m%d_%H%M")
mkdir -p "/var/log/de/$day"
php ki_rptick.php > "/var/log/de/$day/ki_rp_${ts}.txt"
php ki_tick.php   > "/var/log/de/$day/ki_${ts}.txt"
