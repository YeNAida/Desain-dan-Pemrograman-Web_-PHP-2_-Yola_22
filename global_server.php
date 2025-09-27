<?php 
// Menampilkan semua informasi yang tersedia dalam array $_SERVER 
echo '<pre>'; print_r($_SERVER); echo '</pre>';
// Informasi dari HTTP Header
echo 'HTTP Host (nama host yang diakses client): '.$_SERVER['HTTP_HOST'].'<br>'; 
echo 'HTTP Connection (tipe koneksi client): '.$_SERVER['HTTP_CONNECTION'].'<br>'; 
echo 'HTTP Cache Control (kontrol cache dari client): '.$_SERVER['HTTP_CACHE_CONTROL'].'<br>'; 
echo 'HTTP SEC CH UA (informasi browser client): '.$_SERVER['HTTP_SEC_CH_UA'].'<br>'; 
echo 'HTTP SEC CH UA Mobile (status mobile/desktop): '.$_SERVER['HTTP_SEC_CH_UA_MOBILE'].'<br>'; 
echo 'HTTP SEC CH UA Platform (sistem operasi client): '.$_SERVER['HTTP_SEC_CH_UA_PLATFORM'].'<br>'; 
echo 'HTTP Upgrade Insecure Requests (upgrade http ke https): '.$_SERVER['HTTP_UPGRADE_INSECURE_REQUESTS'].'<br>'; 
echo 'HTTP Accept (jenis konten yang diterima client): '.$_SERVER['HTTP_ACCEPT'].'<br>'; 
echo 'HTTP SEC Fetch Site (sumber request): '.$_SERVER['HTTP_SEC_FETCH_SITE'].'<br>'; 
echo 'HTTP SEC Fetch Mode (mode fetch request): '.$_SERVER['HTTP_SEC_FETCH_MODE'].'<br>'; 
echo 'HTTP SEC Fetch User (indikasi interaksi user): '.$_SERVER['HTTP_SEC_FETCH_USER'].'<br>'; 
echo 'HTTP SEC Fetch Dest (tujuan fetch request): '.$_SERVER['HTTP_SEC_FETCH_DEST'].'<br>'; 
echo 'HTTP Accept Encoding (encoding yang didukung client): '.$_SERVER['HTTP_ACCEPT_ENCODING'].'<br>'; 
echo 'HTTP Accept Language (bahasa yang diterima client): '.$_SERVER['HTTP_ACCEPT_LANGUAGE'].'<br>'; 
echo 'HTTP Cookie (data cookie yang dikirim client): '.$_SERVER['HTTP_COOKIE'].'<br>'; 

// Informasi PATH & Sistem
echo 'PATH (lokasi direktori yang bisa diakses): '.$_SERVER['PATH'].'<br>'; 
echo 'SystemRoot (lokasi folder sistem Windows): '.$_SERVER['SystemRoot'].'<br>'; 
echo 'COMSPEC (lokasi command prompt Windows): '.$_SERVER['COMSPEC'].'<br>'; 
echo 'PATHEXT (ekstensi file yang dikenali sistem): '.$_SERVER['PATHEXT'].'<br>'; 
echo 'WINDIR (lokasi folder Windows): '.$_SERVER['WINDIR'].'<br>'; 

// Informasi Server
echo 'Server Signature (signature server): '.$_SERVER['SERVER_SIGNATURE'].'<br>'; 
echo 'Server Software (software yang digunakan server): '.$_SERVER['SERVER_SOFTWARE'].'<br>'; 
echo 'Server Name (nama server): '.$_SERVER['SERVER_NAME'].'<br>'; 
echo 'Server Address (alamat IP server): '.$_SERVER['SERVER_ADDR'].'<br>'; 
echo 'Server Port (port server): '.$_SERVER['SERVER_PORT'].'<br>'; 
echo 'Server Admin (email admin server): '.$_SERVER['SERVER_ADMIN'].'<br>'; 

// Informasi Client
echo 'Remote Address (alamat IP client): '.$_SERVER['REMOTE_ADDR'].'<br>'; 
echo 'Remote Port (port client): '.$_SERVER['REMOTE_PORT'].'<br>'; 

// Informasi File & Path
echo 'Document Root (folder utama server): '.$_SERVER['DOCUMENT_ROOT'].'<br>'; 
echo 'Context Prefix (prefix context server): '.$_SERVER['CONTEXT_PREFIX'].'<br>'; 
echo 'Context Document Root (context root server): '.$_SERVER['CONTEXT_DOCUMENT_ROOT'].'<br>'; 
echo 'Script Filename (lokasi lengkap file yang dijalankan): '.$_SERVER['SCRIPT_FILENAME'].'<br>'; 
echo 'Script Name (nama script): '.$_SERVER['SCRIPT_NAME'].'<br>'; 
echo 'PHP Self (path script relatif): '.$_SERVER['PHP_SELF'].'<br>'; 

// Informasi Request
echo 'Request Scheme (skema request: http/https): '.$_SERVER['REQUEST_SCHEME'].'<br>'; 
echo 'Gateway Interface (interface gateway CGI): '.$_SERVER['GATEWAY_INTERFACE'].'<br>'; 
echo 'Server Protocol (protokol server): '.$_SERVER['SERVER_PROTOCOL'].'<br>'; 
echo 'Request Method (metode request: GET/POST): '.$_SERVER['REQUEST_METHOD'].'<br>'; 
echo 'Query String (parameter di URL): '.$_SERVER['QUERY_STRING'].'<br>'; 
echo 'Request URI (alamat request lengkap): '.$_SERVER['REQUEST_URI'].'<br>'; 

// Informasi Waktu
echo 'Request Time Float (waktu request dengan pecahan detik): '.$_SERVER['REQUEST_TIME_FLOAT'].'<br>'; 
echo 'Request Time (waktu request): '.$_SERVER['REQUEST_TIME'].'<br>'; 

?>