# OAuth VUE authorization_code PKCE example

1. create .env in ./ with content

    ```text
    EXT_PORT=3000
    ```

2. create .env in ./app/ with content

    ```text
    VITE_AUTH_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/authorize
    VITE_TOKEN_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/token
    VITE_APP_ID=<application id จากหน้า overview>
    VITE_CALLBACK_URL=http://localhost:3000/callback
    VITE_SCOPE=api://cmu/Mis.Account.Read.Me.Basicinfo offline_access
    VITE_BASICINFO_URL=https://api.cmu.ac.th/mis/cmuaccount/prod/v3/me/basicinfo
    VITE_LOGOUT_URL=https://login.microsoftonline.com/cf81f1df-de59-4c29-91da-a2dfd04aa751/oauth2/v2.0/logout?post_logout_redirect_uri=http://localhost:3000
    ```
