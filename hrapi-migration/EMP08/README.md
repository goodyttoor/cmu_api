# EMP08


| Group               | V2                                   | V3                                                                                        |
|------------------------|---------------------------------------------|------------------------------------------------------------------------------------------------|
| EMP08-4-01 [CLIENT_CREDENTIALS] ข้อมูลเลข อัตรากำลังทั้งหมด ทั้งที่มีคนครอง และ ว่าง  | mishr.{_orgid}.hrpositionnumber | Mis.Hr.Read.{organizationId}.HrPositionNumber |
| EMP08-4-02 [CLIENT_CREDENTIALS] ข้อมูลเลข อัตรากำลังอาจารย์ของคณะ/ภาควิชา/สำนักวิชา ที่ครองอยู่ ที่ว่าง ที่เกษียณ ที่เสนอขอกรอบอัตราจ้างพนักงานมหาวิทยาลัยชั่วคราว เงินแผ่นดิน ข้าราชการ  | mishr.{_orgid}.hrpositionnumber  | Mis.Hr.Read.{organizationId}.HrPositionNumber  |
| EMP08-4-03 [CLIENT_CREDENTIALS] ข้อมูลเลข งบประมาณของพนักงานตามหน่วยงาน | mishr.{_orgid}.employeebudget | Mis.Hr.Read.{organizationId}.Employeebudget |
| EMP08-4-04 [CLIENT_CREDENTIALS] API สำหรับสุ่มรายชื่ออีเมลบุคลากรปัจจุบัน ที่ไม่ใช่ผู้บริหาร | mishr.{_orgid}.HrPositionNumber | Mis.Hr.Read.{organizationId}.HrPositionNumber |
| EMP08-4-05 [CLIENT_CREDENTIALS] รายชื่ออีเมลและตำแหน่งของผู้บริหารระดับสูง รวมถึงข้อมูลตำแหน่งและส่วนงานของบุคลากร | mishr.{_orgid}.Executive | Mis.Hr.Read.{organizationId}.Executive |
| EMP08-4-06 [CLIENT_CREDENTIALS] API เพื่อตรวจสอบสถานะการทำงานของบุคลากรโดยใช้ CMU Email โดยระบบสามารถส่งคืนข้อมูลสถานะการทำงาน (ทำงานปกติ / เกษียณ / อื่น ๆ) และสังกัดส่วนงานหลัก | mishr.{_orgid}.Workstatus | Mis.Hr.Read.{organizationId}.Workstatus |
| EMP08-4-07 [CLIENT_CREDENTIALS] API สำหรับสุ่มรายชื่ออีเมลบุคลากรปัจจุบัน ที่ไม่ใช่ผู้บริหาร | mishr.{_orgid}.Basicinfo | Mis.Hr.Read.{organizationId}.Basicinfo |
