<?php
$path = 'C:\xampp\htdocs\cuti karyawan\data\requests.json';
$requests = json_decode(file_get_contents($path), true);
$requests[0]['status'] = 'Disetujui';
$requests[0]['catatan'] = 'Disetujui oleh admin';
$requests[0]['updated_at'] = date('d-m-Y H:i:s');
file_put_contents($path, json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo $requests[0]['status'];
