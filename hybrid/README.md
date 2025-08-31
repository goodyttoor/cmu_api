# hybrid flow

<https://learn.microsoft.com/en-us/entra/identity-platform/v2-oauth2-auth-code-flow#request-an-id-token-as-well-or-hybrid-flow>

* ขั้นตอนการตั้งค่า Application เพื่อใช้งาน hybrid flow จะคล้ายกับ authorization code flow แบบใช้ client secret โปรดดู [authorization code grant (client_secret)](../auth-code-client-secret/)

* พี่เติมเข้ามาคือเลือกใช้งาน ID tokens ดังรูป
![authentication](./images/hybrid_01.png)

* ขอ scope **openid** เพิ่ม ดังตัวอย่าง

```text
EXT_PORT=8080
AUTH_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/authorize
TOKEN_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/token
CALLBACK_URL=http://localhost:8080/callback.php
CLIENT_ID=<application id จากหน้า overview>
CLIENT_SECRET=<secret ที่ copy ไว้>
SCOPE=api://cmu/Mis.Account.Read.Me.Basicinfo offline_access openid
BASICINFO_URL=https://api.cmu.ac.th/mis/cmuaccount/prod/v3/me/basicinfo
LOGOUT_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/logout?post_logout_redirect_uri=http://localhost:8080
```

* การขอ authorization จะเปลี่ยน **response_type=code** เป็น **response_type=code openid** เพิ่ม **response_mode=form_post** และ **nonce=$nonce** โดยที่ nouce คือค่าสุ่มควรเก็บไว่้ใน session ใช้ตรวจสอบ id token ว่ามาจากเริ่ม authorize ของเราจริง ๆ หรือไม่ ดังตัวอย่าง

```php
session_start();

$_SESSION['nonce'] = random_int(100000,999999);

$url_template = '$auth_url?client_id=$client_id&response_type=code id_token&redirect_uri=$redirect_uri&scope=$scope&response_mode=form_post&nonce=$nonce';

$vars = array(
    '$auth_url' => getenv('AUTH_URL'),
    '$client_id' => getenv('CLIENT_ID'),
    '$redirect_uri' => getenv('CALLBACK_URL'),
    '$scope' => getenv('SCOPE'),
    '$nonce' => $_SESSION['nonce']
);

$url = strtr($url_template,$vars);
```

* logic ใน callback url จากเดิมจะใช้ code จาก query string ในขั้นตอนแลก access token เปลี่ยนมาใช้ content จาก POST body ดังตัวอย่าง อนึ่งใน hybrid flow จะได้ id token กลับมาใน POST body ด้วย กรณีเว็บเป็น stateful สามารถนำ id token ไป validate แล้วเอา user id ใน id token ไปสร้าง session แล้วใช้งานได้ แต่ถ้าต้องการดึงข้อมูลจาก api ก็ต้องนำ code จาก POST body สร้าง POST request ไปแลก access token มาเหมือนเดิม

```php
// Load environment variables
$data = [
    'grant_type' => 'authorization_code',
    'client_id' => getenv('CLIENT_ID'),
    'client_secret' => getenv('CLIENT_SECRET'),
    'redirect_uri' => getenv('CALLBACK_URL'),
    'scope' => getenv('SCOPE'),
    'code' => $_POST['code']
];


//get acess token
$options = [
    CURLOPT_URL => getenv('TOKEN_URL'),
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($data),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/x-www-form-urlencoded'
    ],
];

$ch = curl_init();
curl_setopt_array($ch, $options);
$response = curl_exec($ch);
curl_close($ch);
```

* ตัวอย่าง code poc อยู่ที่ **example/oauth-php-hybrid**
