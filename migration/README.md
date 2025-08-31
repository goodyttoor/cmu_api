# CMU OAuth to Entra ID migration

Application ส่วนใหญ่เปลี่ยนค่าตัวแปร 6 ตัวแปรนี้จะใช้งานได้เลย

| Variable               | CMU OAuth                                   | Entra ID                                                                                       |
|------------------------|---------------------------------------------|------------------------------------------------------------------------------------------------|
| Authorization endpoint | <https://oauth.cmu.ac.th/v2/Authorize.aspx> | <https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/authorize> |
| Token endpoint         | <https://oauth.cmu.ac.th/v2/GetToken.aspx>  | <https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/token>     |
| Client id              | From CMU OAuth                              | From Entra ID Application registrations                                                        |
| Client secret          | From CMU OAuth                              | From Entra ID Application registrations                                                        |
| Scope                  | cmuitaccount.basicinfo                      | api://cmu/Mis.Account.Read.Me.Basicinfo                                                        |
| Basic info endpoint    | <https://misapi.cmu.ac.th/cmuitaccount/v1/api/cmuitaccount/basicinfo> | <https://api.cmu.ac.th/mis/cmuaccount/prod/v3/me/basicinfo>          |
