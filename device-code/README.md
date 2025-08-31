# device code flow

![device-code](./images/device-code-1.jpg)

<https://learn.microsoft.com/en-us/entra/identity-platform/v2-oauth2-device-code>

* ขั้นตอนการตั้งค่า Application เพื่อใช้งาน OAuth 2.0 device code flows
  * เปิดใช้งาน Advanced settings -> Allow public client flows
  * เพิ่ม permission ให้กับแอพ หรือการขอ scope ของ application

1. จาก Application ที่สร้าง ที่ **Authentication** **Advanced settings** -> **Allow public client flows** เลือกเป็น **Yes** แล้ว **Save**

    ![device-code](./images/device-code-2.jpg)

2. เพิ่ม permission ให้กับ Application ไปที่ **API permission** -> **+ Add permission** -> **APIs my organization uses** -> พิมพ์คำว่า CMU API -> กดที่ **CMU API** -> **Delegated permissions** -> **Mis** -> เลือก **Mis.Account.Read.Me.Basicinfo** -> **Add permissions**

    ![device-code](./images/device-code-3.jpg)

3. ใช้ http request client เช่น postman ในตัวอย่า่งนี้ใช้ thunder client สร้าง request **POST** ไปที่ <https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/devicecode> โดยให้ request **content-type** เป็น  **application/x-www-form-urlencoded** มี body คือ **client_id**=[client_id ของ application ที่สร้าง]&**scope**=api://cmu/Mis.Account.Read.Me.Basicinfo หรือ scope ที่ขอ ดังตัวอย่างในรูป แล้วส่ง request จะได้ reponse ดังรูป

    ![device-code](./images/device-code-4.jpg)

4. สร้าง **POST** request ไปที่ <https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/token> โดยให้ request **content-type** เป็น  **application/x-www-form-urlencoded** มี body คือ **client_id**=[client_id ของ application ที่สร้าง]&**device_code**=[มาจาก response ของ authorization request]&grant_tpye=urn:ietf:params:oauth:grant-type:device_code ดังตัวอย่างในรูป แล้วส่ง request จะได้ reponse ดังรูป

    ![device-code](./images/device-code-5.jpg)

5. ใช้ browser เปิด <https://microsoft.com/devicelogin> แล้วระบุ user_code ที่ได้จาก authorization request ดังภาพ ทำการ authentication จะพบหน้าแจ้งให้ปิด browser ได้

    ![device-code](./images/device-code-6.jpg)

    ![device-code](./images/device-code-7.jpg)

6. ส่ง request ในข้อ 4. อีกครั้งจะได้ access_token ดังภาพ

    ![device-code](./images/device-code-8.jpg)

7. ใช้ access token request แบบ GET ไปที่ basic info api <https://api.cmu.ac.th/mis/cmuaccount/prod/v3/me/basicinfo> ได้ดังภาพ

    ![device-code](./images/device-code-9.jpg)

8. ลองนำ flow มาสร้างเป็น application จาก root repo ไปที่ **example/oauth-php-device-code** สร้างไฟล์ **.env** โดยมีเนื้อหาดังนี้

    ```text
    EXT_PORT=8080
    AUTH_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/devicecode
    TOKEN_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/token
    CLIENT_ID=<application id จากหน้า overview>
    SCOPE=api://cmu/Mis.Account.Read.Me.Basicinfo
    BASICINFO_URL=https://api.cmu.ac.th/mis/cmuaccount/prod/v3/me/basicinfo
    ```

9. run php application ด้วยคำสั่ง

    ```bash
    docker compose up -d
    ```

10. เปิด browser ไปที่ <http://localhost:8080> แล้ว log in ใช้งาน

    ![device-code](./images/device-code-10.jpg)

    จะพบหน้าที่มี user_code แล้ว QR code ของ url ที่ใช้ login ลองใช้โทรศัพท์อ่าน QR แล้ว login Entra ID บน โทรศัพท์

    ![device-code](./images/device-code-11.jpg)

    หน้าเว็บจะ Refresh ทุก 10 วินาที หลังจาก login บนโทรศัพท์แล้ว การ refresh รอบถัดไปจะแสดงข้อมูล basic info ของ user ที่ log in สำเร็จ

    ![device-code](./images/device-code-12.jpg)

11. review source code
