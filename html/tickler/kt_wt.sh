cd /var/www/html/tickler/

day=$(date "+%Y_%m%d")
ts=$(date "+%Y_%m%d_%H%M")
mkdir -p "/var/log/de/$day"
php kt.php        > "/var/log/de/$day/kt_${ts}.txt"
php wt.php        > "/var/log/de/$day/wt_${ts}.txt"
php ki_rptick.php > "/var/log/de/$day/ki_rp_${ts}.txt"
php ki_tick.php   > "/var/log/de/$day/ki_${ts}.txt"
