# authorization code grant (client_secret)

![auth code](./images/auth-code-secret-00.jpg)
<https://learn.microsoft.com/en-us/entra/identity-platform/v2-oauth2-auth-code-flow>

* ขั้นตอนการตั้งค่า Application เพื่อใช้งาน OAuth2.0 authorization code แบบใช้ client secret ซึ่งเป็น flow เดียวกันกับ CMU OAuth

  * ตั้งค่า Redirect URIs หรือ callback url

  * สร้าง secret โดย **secret จะมีอายุสูงสุด 2 ปี** โปรดบันทึกวันหมดอายุ เพื่อเปลี่ยน secret ก่อนหมดอายุเพื่อป้องกัน Application ทำงานไม่ได้

  * เพิ่ม permission ให้กับแอพ หรือการขอ scope ของ application

1. จาก application ที่สร้างขึ้น ไปที่ **Authentication** -> **+ Add a platform** -> **Web**

   ![authentication](./images/auth-code-secret-01.jpg)

2. ระบุ **Redirect URIs** เป็น **<http://localhost:8080/callback.php>** หรือเป็น url ของ application จริง แล้วกด **Configure**

   ![authentication](./images/auth-code-secret-02.jpg)

3. สร้าง secret โดย ไปที่ **Certificates & secrets** -> **+ New client secret** -> เลือกอายุของ secret แล้วกด **Add** เมื่อสร้างแล้วต้อง copy secret ออกมา ถ้าไปหน้าอื่นแล้วจะกลับมาดู secret ไม่ได้ กรณีจำไม่ได้สามารถลบแล้วสร้าง secret ใหม่ได้
   ![authentication](./images/auth-code-secret-03.jpg)

   ![authentication](./images/auth-code-secret-04.jpg)

4. เพิ่ม permission ให้กับ Application ไปที่ **API permission** -> **+ Add permission** -> **APIs my organization uses** -> พิมพ์คำว่า CMU API -> กดที่ **CMU API**

   ![authentication](./images/auth-code-secret-05.jpg)

5. เลือก **Delegated permissions** -> **Mis** -> เลือก **Mis.Account.Read.Me.Basicinfo** -> **Add permissions**

    กรณีใช้งานจริงสามารถเพิ่ม permission ได้มากว่า 1 ตามแต่ application ต้องการเข้าถึงข้อมูลอะไร แต่ไม่ควรขอ permission มากเกินกว่าที่จำเป็น ให้ขอน้อยที่สุดเท่าที่ application จะทำงานได้

   ![authentication](./images/auth-code-secret-06.jpg)

6. clone git repo นี้ไปยังเครื่อง local จาก repo root เข้าไปที่ folder **example/oauth-php-auth-code-client-secret** สร้างไฟล์ **.env** โดยระบุเนื้อหาดังนี้

    ```text
    EXT_PORT=8080
    AUTH_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/authorize
    TOKEN_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/token
    CALLBACK_URL=http://localhost:8080/callback.php
    CLIENT_ID=<application id จากหน้า overview>
    CLIENT_SECRET=<secret ที่ copy ไว้>
    SCOPE=api://cmu/Mis.Account.Read.Me.Basicinfo offline_access
    BASICINFO_URL=https://api.cmu.ac.th/mis/cmuaccount/prod/v3/me/basicinfo
    LOGOUT_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/logout?post_logout_redirect_uri=http://localhost:8080
    ```

7. run php application ด้วยคำสั่ง

    ```bash
    docker compose up -d
    ```

8. เปิด browser ไปที่ <http://localhost:8080> แล้ว log in ใช้งาน

    ![authentication](./images/auth-code-secret-07.jpg)

    หน้าจอ consent

    ![authentication](./images/auth-code-secret-08.jpg)

    response ของ php application

    ![authentication](./images/auth-code-secret-09.jpg)

9. review source code
