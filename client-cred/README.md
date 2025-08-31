# client credentials grant

![client-cred](./images/client-cred-01.jpg)

<https://learn.microsoft.com/en-us/entra/identity-platform/v2-oauth2-client-creds-grant-flow>

* ขั้นตอนการตั้งค่า Application เพื่อใช้งาน OAuth2.0 client credentials

  * สร้าง secret โดย **secret จะมีอายุสูงสุด 2 ปี** โปรดบันทึกวันหมดอายุ เพื่อเปลี่ยน secret ก่อนหมดอายุเพื่อป้องกัน Application ทำงานไม่ได้
  
  * เพิ่ม permission ให้กับแอพ หรือการขอ scope ของ application

1. สร้าง secret โดย ไปที่ **Certificates & secrets** -> **+ New client secret** -> เลือกอายุของ secret แล้วกด **Add** เมื่อสร้างแล้วต้อง copy secret ออกมา ถ้าไปหน้าอื่นแล้วจะกลับมาดู secret ไม่ได้ กรณีจำไม่ได้สามารถลบแล้วสร้าง secret ใหม่ได้

    ![client-cred](./images/client-cred-02.jpg)

    ![client-cred](./images/client-cred-03.jpg)

2. เพิ่ม permission ให้กับ Application ไปที่ **API permission** -> **+ Add permission** -> **APIs my organization uses** -> พิมพ์คำว่า CMU API -> กดที่ **CMU API**

    ![client-cred](./images/client-cred-04.jpg)

3. เลือก **Application permissions** -> **Infra** -> เลือก **Infra.Poc.Read.Devday** -> **Add permissions**

    การขอ Application permission ตอน Authorize จะได้ roles ทั้งหมดของ Applicaiton นั้น ควรแยก Application เพื่อแยกขอ Application permision ทำหรับงานนั้น ๆ ไม่ควร สร้าง application เดียวแล้วขอ Application permission หลาย ๆ อันเพื่อใช้ในหลาย ๆ งาน

    ![client-cred](./images/client-cred-05.jpg)

4. แจ้ง Application id และ Application Name แก้เจ้าของ API เพื่อให้เจ้าของ API แจ้ง ITSC ทำ Admin consent

5. ขอ access token โดยใช้ api request tool ตัวอย่างเช่น thunder client โดยสร้าง request method POST ไปที่ <https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/token> โดยมี body ดังภาพ โดย client_id และ client secret จะเป็นของแต่ละ application

    ![client-cred](./images/client-cred-08.jpg)

6. นำ access token ที่ได้ request ไปยัง protected api <https://api.cmu.ac.th/infra/poc/devday/anything>

    ![client-cred](./images/client-cred-09.jpg)

7. หลังจาก Admin consent แล้ว จาก repo root เข้าไปที่ folder **example/oauth-php-client-cred** สร้างไฟล์ **.env** โดยระบุเนื้อหาดังนี้

    ```text
    EXT_PORT=8080
    TOKEN_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/token
    CLIENT_ID=<application id จากหน้า overview>
    CLIENT_SECRET=<secret ที่ copy ไว้>
    SCOPE=api://cmu/.default
    API_URL=https://api.cmu.ac.th/infra/poc/devday/anything
    ```

8. run php application ด้วยคำสั่ง

    ```bash
    docker compose up -d
    ```

9. เปิด browser ไปที่ <http://localhost:8080> แล้ว log in ใช้งาน

    reponse กรณีไม่ได้รับ Admin consent

    ![client-cred](./images/client-cred-06.jpg)

    reponse กรณีได้รับ Admin consent

    ![client-cred](./images/client-cred-07.jpg)

10. review source code
