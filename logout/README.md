# log out idp/Entra ID

เนื่องจากการใช้ Entra ID จะเป็น sso การ log out จาก application โดยการทำลาย session หรือ invalidate token ฝั่ง application แต่ไม่ได้ log out จาก Entra ID อาจมีกรณีที่ user ใช้งานเครื่องคอมพิวเตอร์ร่วมกัน คนที่มาใช้งานต่อ อาจจะทะลุเข้าไปด้วย user ที่ใช้งานก่อนหน้าได้ เพื่อความปลอดภัย appliaction จำเป็นที่จะต้อง log out Entra ID ด้วย โดยวิธีการ log out Entra ID คือ ให้ไปที่ url

```text
https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/logout?post_logout_redirect_uri=<application_logout_url>
```

จะพบหน้า log out Entra ID ดังภาพ

  ![log out entra id](./images/logout_01.jpg)

user คลิกที่ account ที่ต้องการ log out จะเป็นทำลาย session ของ Entra ID แล้วระบบจะ redirect ไปที่ url ที่ระบุใน query string **post_logout_redirect_url** ใน log out url ของ Entra ID ข้างต้น ซึ่งควรเป็น log out url ของ application ที่ทำลาย session ของ application จึงเป็นการ Log out ออกจากระบบอย่างสมบูรณ์ทั้ง Entra ID และ Application

ใด ๆ  แล้ว ควรแจ้ง user ให้ใช้ incognito mode หรือ private browsing mode หรือโหมดไม่ระบุตัวตนในการใช้เครื่อง computer ที่ไม่ใช่เครื่องส่วนบุคคลหรือ computer ที่ใช้งานร่วมกับผู้อื่น การปิดหน้าต่างของ private browsing จะลบ session ทุกอย่าง
