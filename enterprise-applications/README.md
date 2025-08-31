# Enterprise Applications

* ขั้นตอนการใช้งาน SAML บน Enterprise application
  * แจ้ง Global admin เพื่อขอสร้าง Enterprise application
  * Global administrator ตรวจสอบว่าผู้ขอมี role application developer ไหม
  * หลังจากตวจสอบเสร็จ Global administrator จะสร้าง Enterprise application พร้อมกับกำหนดให้ผู้ขอเป็น owner ของ Enterprise application ที่สร้างขึ้น

1. หลังจาก Global administrator สร้าง Enterprise application ให้แล้ว ไปที่ Application registration จะพบ Application ที่สร้างขึ้น ไปที่ **API permission** -> **Enterprise Applications**

   ![enterprise-app](./images/enterprise-app-01.jpg)

2. ที่ Enterprise Application ไปที่ **Single sign-on** -> **SAML**

   ![enterprise-app](./images/enterprise-app-02.jpg)

3. สามารถตั้งค่า SAML ต่าง ๆ ให้สอดคล้องกับ SP ที่ต้องการเชื่อมต่อผ่าน SAML ได้

   ![enterprise-app](./images/enterprise-app-03.jpg)

4. ที่ **Properties** -> **Assignment required?** ค่าเริ่มต้นจะเป็น **Yes** คือต้องระบุ **users** หรือ **groups** ที่จะสามารถ log in ผ่าน Application นี้ได้ ถ้าไม่ต้องการระบุ ให้เลือกเป็น **No** แล้วกด **Save** นั่นหมายถึง**ทุก user ของมชจะสามารถ login ได้**

   ![enterprise-app](./images/enterprise-app-04.jpg)

5. การระบุ Users and groups ไปที่ **User and groups** -> **+ Add user/group**

   ![enterprise-app](./images/enterprise-app-05.jpg)

   คลิกที่ **Users and groups** พิมพ์ชื่อ user หรือ group ที่ต้องการ เลือก user หรือ group ที่ต้องการ กด **select** แล้วกด **Assign**

   ![enterprise-app](./images/enterprise-app-06.jpg)
