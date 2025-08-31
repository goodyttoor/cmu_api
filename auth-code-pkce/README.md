# authorization code grant (client_secret)

![pkce](./images/pkce-01.jpg)
<https://learn.microsoft.com/en-us/entra/identity-platform/v2-oauth2-auth-code-flow>

* ขั้นตอนการตั้งค่า Application เพื่อใช้งาน OAuth2.0 authorization code แบบใช้ PKCE จะคล้ายคลึงกับแบบใช้ client_secret แต่ไม่มีการใช้ client_secret

  * ตั้งค่า Redirect URIs หรือ callback url
  
  * เพิ่ม permission ให้กับแอพ หรือการขอ scope ของ application

1. จาก application ที่สร้างขึ้น ไปที่ **Authentication** -> **+ Add a platform** -> **Single-page application**

    ![pkce](./images/pkce-02.jpg)

2. ระบุ **Redirect URIs** เป็น **<http://localhost:3000/callback>** หรือเป็น url ของ application จริง แล้วกด **Configure**

    ![pkce](./images/pkce-03.jpg)

3. เพิ่ม permission ให้กับ Application ไปที่ **API permission** -> **+ Add permission** -> **APIs my organization uses** -> พิมพ์คำว่า CMU API -> กดที่ **CMU API** -> **Delegated permissions** -> **Mis** -> เลือก **Mis.Account.Read.Me.Basicinfo** -> **Add permissions**

    ![pkce](./images/pkce-04.jpg)

4. จาก repo root เข้าไปที่ folder **example/oauth-vue-auth-code-pkce** สร้างไฟล์ **.env** โดยระบุเนื้อหาดังนี้

    ```text
    EXT_PORT=3000
    ```

5. สร้างไฟล์ **.env** ใน **example/oauth-vue-auth-code-pkce/app** โดยระบุเนื้อหาดังนี้

    ```text
    VITE_AUTH_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/authorize
    VITE_TOKEN_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/token
    VITE_APP_ID=<application id จากหน้า overview>
    VITE_CALLBACK_URL=http://localhost:3000/callback
    VITE_SCOPE=api://cmu/Mis.Account.Read.Me.Basicinfo offline_access
    VITE_BASICINFO_URL=https://api.cmu.ac.th/mis/cmuaccount/prod/v3/me/basicinfo
    VITE_LOGOUT_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/logout?post_logout_redirect_uri=http://localhost:3000
    ```

6. run php application ด้วยคำสั่ง

    ```bash
    docker compose up -d
    ```

7. เปิด browser ไปที่ <http://localhost:3000> แล้ว log in ใช้งาน

    ![pkce](./images/pkce-05.jpg)

    หน้าจอ consent

    ![pkce](./images/pkce-06.jpg)

    response ของ vue application

    ![pkce](./images/pkce-07.jpg)

8. กด F12 debug การทำงานของ application และ review source code
