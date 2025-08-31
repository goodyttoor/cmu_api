# Scope / Permission

1. API Document
   * <https://portal-api.cmu.ac.th/MIS_Workspace>
   * <https://portal-api.cmu.ac.th/REG_Workspace>
   * <https://portal-api.cmu.ac.th/SCMC_Workspace>

2. ประเภทของ scope
   * **AUTHORIZATION_CODE / Delegated permissions** : Access token จะดึงข้อมูลของ account ที่ authentication โดย user จะเป็นผู้ consent

      ![AUTHORIZATION_CODE](./images/scopes-01.jpg)
      ![AUTHORIZATION_CODE](./images/scopes-02.jpg)

   * **CLIENT_CREDENTIAL / Application permission** : Access token จะดึงข้อมูลของ user ได้ตาม permission โดยไม่ต้องขอ consent จาก user แต่ต้องให้ admin consent ต้องใช้ request server to server

      ![CLIENT_CREDENTIAL](./images/scopes-03.jpg)
      ![CLIENT_CREDENTIAL](./images/scopes-04.jpg)

3. การผูก scopes ให้ client app / add app permissions
   * ค้นหา **CMU API** จาก **APIs my organization uses** Scope ของมช.จะอยู่ที่นี่ทั้งหมด

       ![scope](./images/scopes-05.jpg)

   * Scope ของ MS Graph กรณีต้องการสร้าง application ที่ต้องการจัดการ o365 ของ user เช่น email, calendar, OneDrive
     * **อนุญาตเฉพาะ delegated permissions เท่านั้น**
     * **ไม่สามารถสร้าง application ที่ขอ scope ของ CMU API รวมกับ scope ของ MS Graph ใน application เดียวกันได้**

        ![scope](./images/scopes-06.jpg)
