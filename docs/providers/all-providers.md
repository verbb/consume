# All Providers
Consume supports 80+ pre-configured OAuth providers. Instructions on how to connect each provider are detailed below.

:::tip
Don't forget you can use the **Generic** OAuth client if you want to use a provider that's not officially supported.
:::

## Supported Providers
Consume integrates with the following providers:

- [Amazon](https://amazon.com)
- [Apple](https://apple.com)
- [Auth0](https://auth0.com)
- [Aweber](https://aweber.com)
- [Azure](https://azure.microsoft.com)
- [Basecamp](https://basecamp.com)
- [Bitbucket](https://bitbucket.com)
- [Box](https://box.com)
- [Buddy](https://buddy.works)
- [Buffer](https://buffer.com)
- [ConstantContact](https://constantcontact.com)
- [Deezer](https://deezer.com)
- [DeviantArt](https://deviantart.com)
- [Discord](https://discord.com)
- [Disqus](https://disqus.com)
- [Docusign](https://docusign.com)
- [Dribbble](https://dribbble.com)
- [Drip](https://drip.com)
- [Dropbox](https://dropbox.com)
- [Envato](https://envato.com)
- [Etsy](https://etsy.com)
- [Eventbrite](https://eventbrite.com)
- [Facebook](https://facebook.com)
- [Fitbit](https://fitbit.com)
- [Foursquare](https://foursquare.com)
- [FreshBooks](https://freshbooks.com)
- [GitHub](https://github.com)
- [GitLab](https://gitlab.com)
- [Google](https://google.com)
- [GoToWebinar](https://goto.com/webinar)
- [Gumroad](https://gumroad.com)
- [Harvest](https://getharest.com)
- [Heroku](https://heroku.com)
- [HubSpot](https://hubspot.com)
- [Imgur](https://imgur.com)
- [Infusionsoft](https://keap.com)
- [Instagram](https://instagram.com)
- [Jira](https://jira.com)
- [Line](https://line.me)
- [LinkedIn](https://linkedin.com)
- [Linode](https://linode.com)
- [Mailchimp](https://mailchimp.com)
- [Mail.ru](https://mail.ru)
- [Marketo](https://marketo.com)
- [Mastodon](https://mastodon.social)
- [Meetup](https://meetup.com)
- [Microsoft](https://microsoft.com)
- [Microsoft Entra](https://www.microsoft.com/security/business/microsoft-entra)
- [Mollie](https://mollie.com)
- [Odnoklassniki](https://ok.ru)
- [PayPal](https://paypal.com)
- [Pinterest](https://pinterest.com)
- [Pipedrive](https://pipedrive.com)
- [Reddit](https://reddit.com)
- [Salesforce](https://salesforce.com)
- [Shopify](https://shopify.com)
- [Slack](https://slack.com)
- [Snapchat](https://snapchat.com)
- [SoundCloud](https://soundcloud.com)
- [Spotify](https://spotify.com)
- [Square](https://squareup.com)
- [StackExchange](https://stackexchange.com)
- [Strava](https://strava.com)
- [Stripe](https://stripe.com)
- [Sugarcrm](https://sugarcrm.com)
- [TikTok](https://tiktok.com)
- [Trello](https://trello.com)
- [Trustpilot](https://trustpilot.com)
- [Tumblr](https://tumblr.com)
- [Twitch](https://twitch.tv)
- [Twitter](https://twitter.com)
- [Uber](https://uber.com)
- [Unsplash](https://unsplash.com)
- [Vend](https://vend.com)
- [Vimeo](https://vimeo.com)
- [Vkontakte](https://vk.com)
- [WeChat](https://wechat.com)
- [Weibo](https://weibo.com)
- [Yahoo](https://yahoo.com)
- [Yelp](https://yelp.com)
- [Zendesk](https://zendesk.com)
- [Zoho](https://zoho.com)

:::tip
Is your provider not in the list above? [Contact us](https://verbb.io/contact) to submit your interest, or look at the [Custom Client Types](docs:developers/custom-client-types) docs to write your own provider support.
:::

## Amazon
Follow the below steps to connect to the Amazon API.

### Connect to the Amazon API
1. Go to <a href="https://developer.amazon.com/lwa/sp/overview.html" target="_blank">Amazon</a> and login to your account.
1. If you don’t have a Security Profile yet, you’ll need to create one. You can do this by clicking on the **Create a New Security Profile** button on the left side.
1. Populate **Security Profile Name**, **Security Profile Description** and **Consent Privacy Notice URL**.
1. Click the **Save** button.
1. On the right side, under **Manage**, hover over the gear icon and select **Web Settings**.
1. Click the **Edit** button.
1. In the **Allowed Origins** field, enter your primary domain name.
1. In the **Allowed Return URLs** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save** button.
1. Copy the **Client ID** from Amazon and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Amazon and paste in the **Client Secret** field in Consume.


## Apple
Follow the below steps to connect to the Apple API.

:::warning
Apple provider requires active subscription for the [Apple Developer Program](https://developer.apple.com/programs) which costs 99 USD per year.
:::

### Connect to the Apple API
1. Go to <a href="https://developer.apple.com/" target="_blank">Apple Developer Portal</a> and login to your account.
1. Scroll to the section for **Membership details**.
1. Copy the **Team ID** from Apple and paste in the **Team ID** field in Consume.
1. Under **Certificates, Identifiers and Profiles**, click **Identifiers**.
1. Click the blue plus icon at the top of the page.
1. Choose **App IDs** in this first step and **App** as the **App Type**.
1. Add a **Description** and **Bundle ID**. It's recommended to use a reverse-domain value (e.g. `io.verbb`).
1. Ensure to check the checkbox for **Sign In with Apple**.
1. Click the **Continue** button, then **Register**.
1. Create a new identifier, this time choosing **Services IDs**.
1. Add a **Description** and for the **Identifier** use the same value for the **Bundle ID** with `.client` (e.g. `io.verbb.client`).
1. Copy this value used for the **Identifier** and paste in the **Client ID** field in Consume.
1. Click the **Continue** button, then **Register**.
1. Go back to edit the new identifier.
1. Ensure to check the checkbox for **Sign In with Apple** and click the **Configure** button.
    - Pick the associated **Primary App ID** you created earlier.
    - Enter the **Web Domain** for your site.
    - In the **Return URLs** field, enter the value from the **Redirect URI** field in Consume.
    - Click **Save** and the **Continue** and **Register**.
1. Click **Keys** from the sidebar.
1. Click the blue plus icon to register a new key. Give your key a name, and check the **Sign In with Apple** checkbox.
1. Click the **Configure** button and select your primary App ID you created earlier.
1. Copy the **Key ID** from Apple and paste in the **Key File ID** field in Consume.
1. Click the **Download** button (it will only be available once).
1. Copy this file to `config/consume` in your project.
1. Select this file in the **Key File Path** field in Consume.


## Auth0
Follow the below steps to connect to the Auth0 API.

### Connect to the Auth0 API
1. Go to <a href="https://auth0.com/auth/login" target="_blank">Auth0</a> and login to your account.
1. Go to the **Applications** tab in the left panel and then click the **Applications** button.
1. Click the **Create application** button.
1. Select **Regular web Applications** and click the **Create** button.
1. Navigate to the **Settings** tab.
1. In the **Applications URI's** field, enter the value from the **Redirect URI** field in Consume.
1. Find the **Domain** in Auth0, such as `my-tenant.eu.auth0.com`. In Consume, enter `eu` in the **Region** field and `my-tenant` in the **Account** field.
    - For a US domain that ends in `.us.auth0.com`, enter `us` in the **Region** field and include `.us` in the **Account** field, such as `my-tenant.us`.
    - Do the same for a region that Consume doesn’t list, such as `my-tenant.ca` for `my-tenant.ca.auth0.com`.
    - If you use your own domain with Auth0, also enter it in the **Custom Domain** field.
1. Copy the **Client ID** from Auth0 and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Auth0 and paste in the **Client Secret** field in Consume.
1. In the **Scopes** field in Consume, add `openid`, `profile` and `email`, along with `offline_access` so the connection can be refreshed without reconnecting. In Auth0, also check that the **Refresh Token** grant type is on for the application, and turn on **Allow Offline Access** for the API you use.
1. Navigate to the **Users** tab in the user management from the left panel.
1. Click the  **Create User** button.
1. Enter all required details and click the **Create** button.


## Aweber
Follow the below steps to connect to the Aweber API.

### Connect to the Aweber API
1. Go to <a href="https://labs.aweber.com/" target="_blank">AWeber Developer Center</a> and create a developer account.
1. In the top main menu, click on **My Apps**.
1. Click the **Create A New App** button.
1. Fill in the required fields.
    - For **Client Type** select **Confidential**.
1. In the **OAuth Redirect URL** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from AWeber and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from AWeber and paste in the **Client Secret** field in Consume.


## Azure
Follow the below steps to connect to the Azure API.

### Connect to the Azure API
1. Go to the <a href="https://portal.azure.com/" target="_blank">Azure Portal</a> and login to your account.
1. Navigate to **App registrations**.
1. Click the **Register an application** button.
1. Fill in the details, and for the **Redirect URI** field, select **Web** and, enter the value from the **Redirect URI** field in Consume.
1. Click the **Register** button.
1. On the **Overview** page copy the **Application ID** from Azure and paste in the **Client ID** field in Consume.
1. Navigate to **Certificates & secrets** → **Client secrets**.
1. Click the **New client secret** button.
1. Copy the **Client Secret** from Azure and paste in the **Client Secret** field in Consume.

:::warning
This client requests data from Microsoft’s Azure AD Graph API, which Microsoft has retired. Use [Microsoft Entra](#microsoft-entra) for new clients. It uses the Microsoft Graph API instead.
:::


## Basecamp
Follow the below steps to connect to the Basecamp API.

### Connect to the Basecamp API
1. Go to <a href="https://launchpad.37signals.com/integrations" target="_blank">Basecamp</a> and login to your account.
1. Click the **Register Now** button.
1. Enter the **Application Name** and other required fields.
1. In the **Redirect URL** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Register app** button.
1. Copy the **Client ID** from Basecamp and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Basecamp and paste in the **Client Secret** field in Consume.

Requests need a full address that includes your account ID. For a client with the handle `basecamp`, fetch `craft.consume.fetchData('basecamp', 'GET', 'authorization.json')`. In its `accounts`, find the `href` of your account, and add the endpoint to it, such as `craft.consume.fetchData('basecamp', 'GET', 'https://3.basecampapi.com/12345/projects.json')`.


## Bitbucket
Follow the below steps to connect to the Bitbucket API.

### Connect to the Bitbucket API
1. Go to <a href="https://bitbucket.com" target="_blank">Bitbucket</a> and login to your account.
1. Click on your avatar from the navigation bar at the top of the screen.
1. Click on **All workspaces**, and select an appropriate workspace.
1. On the sidebar, select **Settings**.
1. On the sidebar, under **Apps and features**, select **OAuth consumers**.
1. Click the **Add consumer** button.  
1. In the **Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Ensure you pick appropriate **Permissions** such as **Account - Email** and **Account - Read**.
1. Click the **Save** button.
1. Copy the **Key** from Bitbucket and paste in the **Client ID** field in Consume.
1. Copy the **Secret** from Bitbucket and paste in the **Client Secret** field in Consume.


## Box
Follow the below steps to connect to the Box API.

### Connect to the Box API
1. Go to <a href="https://app.box.com/developers/console" target="_blank">Box</a> and login to your account.
1. Click the **Create New App** button.
1. Select **Custom App** and click the **Next** button.
1. Select **Standard OAuth 2.0 (User Authentication)** and click the **Next** button.
1. Enter the **Application Name** and click the **Create App** button.
1. Click the **View Your App** button.
1. In the **OAuth 2.0 Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from Box and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Box and paste in the **Client Secret** field in Consume.


## Buddy
Follow the below steps to connect to the Buddy API.

### Connect to the Buddy API
1. Go to <a href="https://app.buddy.works/my-apps" target="_blank">Buddy</a> and login to your account.
1. Click the **+** button to create a new app.
1. In the **Authorization Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Add** button.
1. Copy the **Client Secret** from Buddy and paste in the **Client Secret** field in Consume.
1. Copy the **Client ID** from Buddy and paste in the **Client ID** field in Consume.


## Buffer
Follow the below steps to connect to the Buffer API.

### Connect to the Buffer API
1. Go to <a href="https://buffer.com/developers/apps/create" target="_blank">Buffer</a> and login to your account.
1. Navigate to **Buffer Apps** and **Create App**.
1. Fill in information about your application.
1. In the **Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Create Application** button.
1. An email will be sent to you with your **Client ID** and **Client Secret**.
1. Copy the **Client ID** from Buffer and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Buffer and paste in the **Client Secret** field in Consume.


## ConstantContact
Follow the below steps to connect to the ConstantContact API.

### Connect to the ConstantContact API
1. Go to the <a href="https://v3.developer.constantcontact.com/login/index.html" target="_blank">Constant Contact</a> application manager, and login to your account.
1. In the top main menu, click on **My Applications**.
1. Click on the **New Application** button at top-right.
1. Enter a name in the popup window and click **Save**.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. In the **Scopes** field in Consume, add the scopes your requests need, along with `offline_access` so the connection can be refreshed without reconnecting.
1. Copy the **API Key** from Constant Contact and paste in the **Client ID** field in Consume.
1. Click the **Generate Secret** button, copy the **App Secret** and paste it into the **Client Secret** field in Consume.


## Deezer
Follow the below steps to connect to the Deezer API.

### Connect to the Deezer API
1. Go to <a href="https://www.deezer.com" target="_blank">Deezer</a> and login to your account.
1. Click the **My Apps** button in the top right corner.
1. Click the **Create a new Application** button.
1. Fill in information about your application.
1. In the **Redirect URL** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Application ID** from Deezer and paste in the **Client ID** field in Consume.
1. Copy the **Secret Key** from Deezer and paste in the **Client Secret** field in Consume.


## DeviantArt
Follow the below steps to connect to the DeviantArt API.

### Connect to the DeviantArt API
1. Go to <a href="https://www.deviantart.com/developers/apps" target="_blank">DeviantArt</a> and login to your account.
1. Click the **Register your Application** button.
1. Select **Confidential** for the client type, as a public one has no Client Secret.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from DeviantArt and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from DeviantArt and paste in the **Client Secret** field in Consume.


## Discord
Follow the below steps to connect to the Discord API.

### Connect to the Discord API
1. Go to <a href="https://discord.com/developers/applications" target="_blank">Discord</a> and login to your account.
1. Click the **New Application** button.
1. Fill the **Name** field and click the **Create** button.
1. On the left side, click on the **OAuth2** menu point in the Settings.
1. In the **Redirects** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save Changes** button.
1. Copy the **Client ID** from Discord and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Discord and paste in the **Client Secret** field in Consume.


## Disqus
Follow the below steps to connect to the Disqus API.

### Connect to the Disqus API
1. Go to <a href="https://disqus.com/profile/login/?next=/api/applications/" target="_blank">Disqus</a> and login to your account.
1. Navigate to **Applications**.
1. Click the **Register new application** button.
1. Fill in the form details.
1. In the **Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save changes** button.
1. Copy the **Public Key** from Disqus and paste in the **Client ID** field in Consume.
1. Copy the **Private Key** from Disqus and paste in the **Client Secret** field in Consume.

Requests also need your app’s secret key. Add it to `query` as `api_secret`, such as `craft.consume.fetchData('disqus', 'GET', 'users/details.json', { query: { api_secret: getenv('DISQUS_API_SECRET') } })`.


## Docusign
Follow the below steps to connect to the Docusign API.

### Connect to the Docusign API
1. Go to <a href="https://admin.docusign.com/" target="_blank">Docusign</a> and login to your account.
1. Navigate to **Settings** → **Apps and Keys**.
1. Click the **Add App & Integration Key** button.
1. Enter an **App Name** and select **Add**.
1. Select **Add Secret Key** to generate a Secret Key.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Integration Key** from Disqus and paste in the **Client ID** field in Consume.
1. Copy the **Secret Key** from Disqus and paste in the **Client Secret** field in Consume.
1. If you add scopes to the **Scopes** field in Consume, include both `signature` and `extended`, in separate rows. Without `extended`, you’ll need to reconnect about 30 days after connecting. With it, the connection continues as long as it’s refreshed at least once every 30 days.

Each Docusign account has its own API address, so use a full address for your requests. For a client with the handle `docusign`, fetch `craft.consume.fetchData('docusign', 'GET', 'userinfo')`. In its `accounts`, find the `base_uri` and `account_id` of your account, and use them together, such as `craft.consume.fetchData('docusign', 'GET', 'https://na3.docusign.net/restapi/v2.1/accounts/12345/templates')`.


## Dribbble
Follow the below steps to connect to the Dribbble API.

### Connect to the Dribbble API
1. Go to <a href="https://dribbble.com/account/applications/new" target="_blank">Dribbble</a> and login to your account.
1. Fill in the form details.
1. In the **Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from Dribbble and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Dribbble and paste in the **Client Secret** field in Consume.


## Drip
Follow the below steps to connect to the Drip API.

### Connect to the Drip API
1. Go to <a href="https://www.getdrip.com/user/applications" target="_blank">Drip</a> and login to your account.
1. Click on **OAuth Applications**.
1. Enter a name for your application, and click the **Create Application** button.
1. In the **Callback URL** field, enter the value from the **Redirect URI** field In Consume.
1. Copy the **Client ID** from Drip and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Drip and paste in the **Client Secret** field in Consume.
1. Click the **Activate** button.


## Dropbox
Follow the below steps to connect to the Dropbox API.

### Connect to the Dropbox API
1. Go to <a href="https://www.dropbox.com/developers/apps" target="_blank">Dropbox</a> and login to your account.
1. Click the **Create app** button.
1. Fill in the form details.
1. In the **Redirect URIs** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **App Key** from Dropbox and paste in the **Client ID** field in Consume.
1. Copy the **App Secret** from Dropbox and paste in the **Client Secret** field in Consume.


## Envato
Follow the below steps to connect to the Envato API.

### Connect to the Envato API
1. Go to <a href="https://build.envato.com/register " target="_blank">Envato</a> and login to your account.
1. Fill in the form details.
1. Ensure you select the following permissions:
    - View and search Envato sites
    - View the user's Envato Account username
    - View the user's email address
    - View the user's account profile details
1. In the **Confirmation URL** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client Secret** from Envato and paste in the **Client Secret** field in Consume.
1. Copy the **OAuth Client ID** from Envato and paste in the **Client ID** field in Consume.


## Etsy
Follow the below steps to connect to the Etsy API.

### Connect to the Etsy API
1. Go to <a href="https://www.etsy.com/developers/register" target="_blank">Etsy</a> and login to your account.
1. Click the **Create a new app** in the sidebar.
1. Fill in the form details.
1. Copy the **Keystring** from Etsy and paste in the **Client ID** field in Consume.
1. Copy the **Shared Secret** from Etsy and paste in the **Client Secret** field in Consume.


## Eventbrite
Follow the below steps to connect to the Eventbrite API.

### Connect to the Eventbrite API
1. Go to <a href="https://www.eventbrite.com/platform/api-keys" target="_blank">Eventbrite</a> and login to your account.
1. Navigate to **Account Settings** → **Developer Links** → **API Keys**.
1. Click the **Create API Key** button.
1. Fill in the form details.
1. In the **OAuth Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Once created, click the **Show API key, client secret and tokens** button.
1. Copy the **API Key** from Eventbrite and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Eventbrite and paste in the **Client Secret** field in Consume.


## Facebook
Follow the below steps to connect to the Facebook API.

### Connect to the Facebook API
1. Go to the <a href="https://developers.facebook.com/apps/" target="_blank">Meta for Developers</a> page.
1. Click the **Create App** button.
1. Select **None** as the **App Type**, and fill in the rest of the details.
1. Once created, in the left-hand sidebar, click the **Add Product** button and select **Facebook Login**.
1. Select **Web** as the type and your website address into **Site URL**.
1. Navigate to **Facebook Login** section in the left-hand sidebar, click **Settings**.
1. For the **Valid OAuth Redirect URIs** setting, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save Changes** button.
1. Navigate to **App Review** → **Requests**.
1. Switch the **App Mode** toggle to **Live**.
1. Click **Request Permissions or Features**.
1. Locate the **public_profile** permission and click the **Get advanced access** button.
1. Locate the **email** permission and click the **Get advanced access** button.
1. Navigate to **Settings** → **Basic** item in the left-hand sidebar.
1. Enter your domain name to the **App Domains** field.
1. Fill in the **Privacy Policy** and **User Data Deletion** fields as applicable.
1. Click the **Save Changes** button.
1. Copy the **App ID** from Facebook and paste in the **Client ID** field in Consume.
1. Copy the **App Secret** from Facebook and paste in the **Client Secret** field in Consume.

The connection lasts about 60 days and can’t be refreshed. Before it ends, renew it by clicking **Disconnect** and then **Connect** on the client in Consume.


## Fitbit
The Fitbit client can no longer connect. Google turned off Fitbit’s API on 2 November 2026 and replaced it with the <a href="https://developers.google.com/health/about" target="_blank">Google Health API</a>, which has a different login and data format.


## Foursquare
Follow the below steps to connect to the Foursquare API.

### Connect to the Foursquare API
1. Go to <a href="https://foursquare.com/login?continue=%2Fdevelopers%2Fapps" target="_blank">Foursquare</a> and login to your account.
1. Click the **Create a new app** button.
1. Fill in your app details. The **Detailed Description** should describe what you plan to do with this integration.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Fill in your details and click the **Save changes** button.
1. Copy the **Client ID** from Foursquare and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Foursquare and paste in the **Client Secret** field in Consume.


## FreshBooks
Follow the below steps to connect to the FreshBooks API.

### Connect to the FreshBooks API
1. Go to <a href="https://my.freshbooks.com/#/developer" target="_blank">FreshBooks</a> and login to your account.
1. Navigate to **Settings** → **Developer Portal**.
1. Click the **Create an App** button.
1. Fill in the form details.
1. In the **Redirect URIs** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save** button.
1. Copy the **Client ID** from FreshBooks and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from FreshBooks and paste in the **Client Secret** field in Consume.


## GitHub
Follow the below steps to connect to the GitHub API.

### Connect to the GitHub API
1. Go to <a href="https://github.com" target="_blank">GitHub</a> and login to your account.
1. Navigate to **Settings** → **Developer settings** → **OAuth Apps**.
1. Click the **New OAuth App** button.
1. In the **Authorization Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Register Application** button.
1. On the following page, click the **Generate Secret** button.
1. Copy the **Client ID** from GitHub and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from GitHub and paste in the **Client Secret** field in Consume.


## GitLab
Follow the below steps to connect to the GitLab API.

### Connect to the GitLab API
1. Go to <a href="https://gitlab.com/profile" target="_blank">GitLab</a> and login to your account.
1. Navigate to the **Applications** tab to add a new application.
1. In the **Redirect/Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save Application** button.
1. Copy the **Application ID** from GitLab and paste in the **Client ID** field in Consume.
1. Copy the **Application Secret** from GitLab and paste in the **Client Secret** field in Consume.


## Google
Follow the below steps to connect to the Google API.

### Connect to the Google API
1. Go to the <a href="https://console.cloud.google.com/apis/credentials" target="_blank">Google API Console</a>.
1. Select an existing project or create a new one.
1. If you have already setup your **OAuth Consent Screen**, you can skip this step.
    1. Go to the **API & Services** → **OAuth Consent Screen**.
    1. Select **External** for the **User Type** setting and click the **Create** button.
    1. Fill in the mandatory fields as applicable and click the **Save and continue** button.
    1. Leave the **Scopes** blank, and click the **Save and continue** button.
1. Next, go to the **APIs & Services** → **Credentials** section.
1. Click **Create Credentials** → **OAuth client ID**.
    1. On the following page, select the **Application Type** as **Web application**.
    1. Provide a suitable **Name** so you can identify it in your Google account. This is not required by Consume.
    1. Under the **Authorized JavaScript origins**, click **Add URI** and enter your project's Site URL.
    1. Under the **Authorized redirect URIs**, click **Add URI** and enter the value from the **Redirect URI** field in Consume.
    1. Then click the **Create** button.
1. Once created, a popup will appear with your OAuth credentials. Copy the **Client ID** and **Client Secret** values and paste into the fields below.
1. Navigate to **OAuth Consent Screen** in the left-hand sidebar.
1. Click the **Publish App** button and **Confirm**.

### Local Testing Proxy
Google requires your Craft install to be on a public domain with SSL enabled. However, you can test out login functionality by using the **Proxy Redirect URI** setting. What this does is modify the URL for the redirect to Verbb servers, to redirect back to your install.

For example, you might have a Redirect URI like the following:

```
http://my-site.test/consume/auth/callback
```

Using this URL for Google won't work, as it'll detect `.test` is a non-public domain name. Using the Proxy Redirect URI will change the redirect URL to be:

```
https://proxy.verbb.io?return=http://my-site.test/consume/auth/callback
```

Here, it routes the request through to our Verbb servers, which forwards on the request to the URL in the `return` parameter (which would be your local project).


## GoToWebinar
Follow the below steps to connect to the GoToWebinar API.

### Connect to the GoToWebinar API
1. Go to <a href="https://developer.goto.com" target="_blank">GoToWebinar</a> and login to your account.
1. Navigate to **OAuth Clients**.
1. Click the **Create a client** button.
1. Click the **Create a New Client** button.
1. Fill in the form details.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from GoToWebinar and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from GoToWebinar and paste in the **Client Secret** field in Consume.


## Gumroad
Follow the below steps to connect to the Gumroad API.

### Connect to the Gumroad API
1. Go to <a href="https://gumroad.com/settings/advanced#application-form" target="_blank">Gumroad</a> and login to your account.
1. Navigate to **Settings** → **Advanced**.
1. Under **Applications**, in the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Create application** button.
1. Copy the **Application ID** from Gumroad and paste in the **Client ID** field in Consume.
1. Copy the **Application Secret** from Gumroad and paste in the **Client Secret** field in Consume.


## Harvest
Follow the below steps to connect to the Harvest API.

### Connect to the Harvest API
1. Go to <a href="https://id.getharvest.com/oauth2/clients/new" target="_blank">Harvest</a> and login to your account.
1. Fill in the form details.
1. In the **Redirect URL** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from Harvest and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Harvest and paste in the **Client Secret** field in Consume.


## Heroku
Follow the below steps to connect to the Heroku API.

### Connect to the Heroku API
1. Go to <a href="https://dashboard.heroku.com/account/applications#api_clients" target="_blank">Heroku</a> and login to your account.
1. Navigate to **Account Settings** → **Applications**.
1. Click the **Register new API client** button.
1. In the **OAuth callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from Heroku and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Heroku and paste in the **Client Secret** field in Consume.


## HubSpot
Follow the below steps to connect to the HubSpot API.

### Connect to the HubSpot API
1. Go to <a href="https://app.hubspot.com/signup/developers/" target="_blank">HubSpot</a> and login to your account.
1. Navigate to **Apps** in the main navigation bar.
1. Click the **Create App** button.
1. Fill in the form details.
1. Click the **Auth** tab.
1. In the **Redirect URLs** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Create App** button.
1. Copy the **Client ID** from HubSpot and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from HubSpot and paste in the **Client Secret** field in Consume.


## Imgur
Follow the below steps to connect to the Imgur API.

### Connect to the Imgur API
1. Go to <a href="https://api.imgur.com/oauth2/addclient" target="_blank">Imgur</a> and login to your account.
1. Enter your **Application name**.
1. Select **OAuth 2 authorization with a callback URL** for the **Authorization type**.
1. In the **Authorization Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save** button.
1. Copy the **Client ID** from Imgur and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Imgur and paste in the **Client Secret** field in Consume.


## Infusionsoft
Follow the below steps to connect to the Infusionsoft API.

### Connect to the Infusionsoft API
1. Go to <a href="https://keys.developer.keap.com/accounts/login" target="_blank">Keap Developer Account</a> and login to your account.
1. Click on your profile dropdown on the top-right of the screen, and select **Apps**.
1. Click the **+ New App** button.
1. Fill out the required details, and be sure to enable APIs (small green icon button).
1. Click the **Create** button.
1. Copy the **Key** from Infusionsoft and paste in the **Client ID** field in Consume.
1. Copy the **Secret** from Infusionsoft and paste in the **Client Secret** field in Consume.


## Instagram
Follow the below steps to connect to the Instagram API. The client signs in with Facebook, so your Instagram account must be a professional account that’s connected to a Facebook Page.

### Connect to the Instagram API
1. Go to the <a href="https://developers.facebook.com/apps/" target="_blank">Meta for Developers</a> page.
1. Click the **Create App** button, and fill in the details.
1. Add the **Facebook Login** product to your app.
1. In the settings for **Facebook Login**, enter the value from the **Redirect URI** field in Consume in the **Valid OAuth Redirect URIs** field.
1. Click the **Save Changes** button.
1. Navigate to **App Settings** → **Basic**.
1. Copy the **App ID** from Meta and paste in the **Client ID** field in Consume.
1. Copy the **App Secret** from Meta and paste in the **Client Secret** field in Consume.
1. Add `instagram_basic` and `pages_show_list` to the **Scopes** field in Consume, in separate rows, along with any others your requests need.

Before people without a role on your app can connect, Meta needs to approve the permissions in **App Review**.

The connection lasts about 60 days and can’t be refreshed. Before it ends, renew it by clicking **Disconnect** and then **Connect** on the client in Consume.


## Jira
Follow the below steps to connect to the Jira Cloud API.

### Connect to the Jira API
1. Go to the <a href="https://developer.atlassian.com/console/myapps/" target="_blank">Atlassian developer console</a> and login to your account.
1. Create an app that uses OAuth 2.0, or select an existing one.
1. Select **Permissions** in the left-hand sidebar, and add the Jira permissions your requests need.
1. Select **Authorization** in the left-hand sidebar, and click **Configure** next to **OAuth 2.0 (3LO)**.
1. In the **Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save changes** button.
1. Select **Settings** in the left-hand sidebar.
1. Copy the **Client ID** from Atlassian and paste in the **Client ID** field in Consume.
1. Copy the **Secret** from Atlassian and paste in the **Client Secret** field in Consume.
1. Add the scopes your requests need to the **Scopes** field in Consume, along with `offline_access` so the connection can be refreshed without reconnecting.

Requests need a full address that includes the ID of your Jira site. For a client with the handle `jira`, fetch `craft.consume.fetchData('jira', 'GET', 'https://api.atlassian.com/oauth/token/accessible-resources')`. Find the `id` of your site, and use it in the address, such as `craft.consume.fetchData('jira', 'GET', 'https://api.atlassian.com/ex/jira/11223344-a1b2-3b33-c444-def123456789/rest/api/3/project/search')`.


## Line
Follow the below steps to connect to the Line API.

### Connect to the Line API
1. Go to <a href="https://developers.line.biz/console/" target="_blank">Line</a> and login to your account.
1. Click the **Create a new provider** button.
1. Fill the **Provider name** field and click the **Create** button.
1. Under the **Channels** panel select the **Create a LINE Login channel** option.
1. Make sure **LINE Login** is selected as **Channel type**.
1. For **Provider** choose the provider from the list, that you just created.
1. Select your **Region**.
1. Add your **Channel icon**, **Channel name** and **Channel description**.
1. At the **App types** select the **Web app** option.
1. Read and consent to the **LINE Developers Agreement**, then click the **Create** button.
1. Scroll down to **OpenID Connect**, click the **Apply** button near the **Email address permission** label.
1. Fill out the form, then click the **Submit** button.
1. Scroll up to the top of the page and choose the **LINE Login** section.
1. In the **Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Under your App name click the **Developing** button.
1. Go to the **Basic settings** tab.
1. Copy the **Channel ID** from Line and paste in the **Client ID** field in Consume.
1. Copy the **Channel Secret** from Line and paste in the **Client Secret** field in Consume.


## LinkedIn
Follow the below steps to connect to the LinkedIn API.

### Connect to the LinkedIn API
1. Go to <a href="https://www.linkedin.com/developers/apps/new" target="_blank">LinkedIn</a> and login to your account.
1. Click the **Create App** button and complete all the required fields.
1. Navigate to the **Products** section.
1. Click the **Select** button for the **Sign In with LinkedIn using OpenID Connect** product.
1. Navigate to the **Auth** section.
1. Click the edit icon for the **Authorized Redirect URLs** field.
1. Enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from LinkedIn and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from LinkedIn and paste in the **Client Secret** field in Consume.

The connection lasts 60 days, and only approved Marketing Developer Platform partners can refresh it. For other apps, renew it before it ends by clicking **Disconnect** and then **Connect** on the client in Consume.


## Linode
Follow the below steps to connect to the Linode API.

### Connect to the Linode API
1. Go to <a href="https://linode.com" target="_blank">Linode</a> and login to your account.
1. Navigate to **Settings** → **OAuth Apps**.
1. Click the **Add an OAuth App** button.
1. In the **Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client Secret** from Linode and paste in the **Client Secret** field in Consume.
1. Copy the **ID** from Linode and paste in the **Client ID** field in Consume.


## Mailchimp
Follow the below steps to connect to the Mailchimp API.

### Connect to the Mailchimp API
1. Go to <a href="https://mailchimp.com" target="_blank">Mailchimp</a> and login to your account.

1. Click on your profile dropdown on the top-right of the screen, and select **Account**.
1. Click on **Extras** → **API keys**.
1. Click the **Register And Manager Your Apps** button.
1. Click the **Register An App** button.
1. Fill in the form details.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from Mailchimp and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Mailchimp and paste in the **Client Secret** field in Consume.

Requests need a full address that starts with your account’s data centre. You’ll find it at the start of the address in your browser when you’re logged in to Mailchimp, such as `us6` in `https://us6.admin.mailchimp.com`. For a client with the handle `mailchimp`, fetch your audiences with `craft.consume.fetchData('mailchimp', 'GET', 'https://us6.api.mailchimp.com/3.0/lists')`.


## Mail.Ru
Follow the below steps to connect to the Mail.ru API.

### Connect to the Mail.Ru API
1. Go to <a href="https://o2.mail.ru/app" target="_blank">Mail.ru</a> and login to your account.
1. Navigate to **Apps**.
1. Click the **Create an application** button.
1. Fill in the form details.
1. In the **All redirect_uri** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Connect site** button.
1. Copy the **Client ID** from Mail.ru and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Mail.ru and paste in the **Client Secret** field in Consume.


## Marketo
Follow the below steps to connect to the Marketo API.

### Connect to the Marketo API
1. Go to <a href="https://login.marketo.com/" target="_blank">Marketo</a> and login to your account.
1. Navigate to **Admin** → **Integration** → **LaunchPoint**.
1. Under **Installed Services** find the **RollWorks API** and click the **View Details** button.
1. Copy the **Client ID** from Marketo and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Marketo and paste in the **Client Secret** field in Consume.
1. Navigate to **Admin** → **Integration** → **Web Services**.
1. Under **REST API**, copy the **Endpoint** from Marketo and paste in the **API Domain** field in Consume.


## Mastodon
Follow the below steps to connect to the Mastodon API.

### Connect to the Mastodon API
1. Go to <a href="https://mastodon.social/about" target="_blank">Mastodon</a> and login to your account.
1. Navigate to **Preferences** and then click the **Development** tab from the left hand side menu.
1. Click the **New Application** button.
1. Fill in the form details.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Submit** button.
1. Copy the **Client Key** from Mastodon and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Mastodon and paste in the **Client Secret** field in Consume.
1. Enter the address of your Mastodon server, such as `https://mastodon.social`, in the **Instance URL** field in Consume.


## Meetup
Follow the below steps to connect to the Meetup API.

### Connect to the Meetup API
1. Go to <a href="https://secure.meetup.com/meetup_api/" target="_blank">Meetup</a> and login to your account.
1. Click the **OAuth Consumers** tab.
1. Click the **Create New Consumer** button, then the **Create one now** button.
1. Fill in the form details.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from Meetup and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Meetup and paste in the **Client Secret** field in Consume.

Meetup’s API uses GraphQL, so every request is a `POST` to `gql-ext`.

```twig
{% set data = craft.consume.fetchData('meetup', 'POST', 'gql-ext', {
    json: {
        query: '{ self { id name } }',
    },
}) %}
```


## Microsoft
Follow the below steps to connect to the Microsoft API.

:::tip
The Microsoft client uses the older Microsoft account (Live) endpoints, which only accept personal Microsoft accounts. For work or school accounts, or the Microsoft Graph API, use the [Microsoft Entra](#microsoft-entra) client instead.
:::

### Connect to the Microsoft API
1. Go to the <a href="https://portal.azure.com/" target="_blank">Azure Portal</a> and login to your account.
1. Navigate to **App registrations**.
1. Click the **Register an application** button.
1. Fill in the details, and for the **Redirect URI** field, select **Web** and, enter the value from the **Redirect URI** field in Consume.
1. Click the **Register** button.
1. On the **Overview** page copy the **Application ID** from Microsoft and paste in the **Client ID** field in Consume.
1. Navigate to **Certificates & secrets** → **Client secrets**.
1. Click the **New client secret** button.
1. Copy the **Client Secret** from Microsoft and paste in the **Client Secret** field in Consume.

## Microsoft Entra
Follow the below steps to connect to the Microsoft Graph API through Microsoft Entra.

### Connect to the Microsoft Entra API
1. Go to the <a href="https://entra.microsoft.com/" target="_blank">Microsoft Entra admin center</a> and login to your account.
1. Navigate to **Applications** → **App registrations**.
1. Click the **New registration** button.
1. Fill in the details, and under **Supported account types**, choose which accounts can connect.
1. For the **Redirect URI** field, select **Web** and enter the value from the **Redirect URI** field in Consume.
1. Click the **Register** button.
1. On the **Overview** page copy the **Application (client) ID** and paste in the **Client ID** field in Consume.
1. If your app only accepts accounts from your organisation, copy the **Directory (tenant) ID** and paste in the **Tenant** field in Consume. Otherwise, leave it as `common`.
1. Navigate to **Certificates & secrets** → **Client secrets**.
1. Click the **New client secret** button.
1. Copy the **Value** of the new secret and paste in the **Client Secret** field in Consume.
1. Navigate to **API permissions** and add the Microsoft Graph permissions your requests need, such as `Calendars.Read`.
1. Add the same permissions to the **Scopes** field in Consume, along with `offline_access` so the connection can be refreshed without reconnecting.

Requests use `https://graph.microsoft.com/v1.0/` as the base URL. For a client with the handle `outlook`, fetch the connected account's calendars with `craft.consume.fetchData('outlook', 'GET', 'me/calendars')`.


## Odnoklassniki
Follow the below steps to connect to the Odnoklassniki API.

### Connect to the Odnoklassniki API
1. Go to <a href="https://ok.ru/app/setup" target="_blank">Odnoklassniki</a> and login to your account.
1. You may need to apply for <a href="https://ok.ru/devaccess" target="_blank">Developer Access</a>.
1. Fill in the form details.
1. Click the **Plus** button.
1. Click the **OAuth** option.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. An email will be sent to you with your **Client ID** and **Client Secret**.
1. Copy the **Public Key** from the email and paste in the **Client ID** field in Consume.
1. Copy the **Secret Key** from the email and paste in the **Client Secret** field in Consume.


## PayPal
Follow the below steps to connect to the PayPal API.

### Connect to the PayPal API
1. Go to your <a href="https://developer.paypal.com/developer/applications/" target="_blank">PayPal REST API</a> application settings.
1. Select either **Sandbox** or **Live** and click the **Create App** button.
1. Enter a **App Name** and select **Merchant** for the **App Type**.
1. Copy the **Client ID** from PayPal and paste in the **Client ID** field in Consume.
1. Copy the **Secret** from PayPal and paste in the **Client Secret** field in Consume.
1. In PayPal, under **Other features**, select **Log in with PayPal**, then **Advanced Settings**.
1. In the **Return URL** field, enter the value from the **Redirect URI** field in Consume.
1. Select the information you need, enter your **Privacy policy URL** and **User agreement URL**, and save. A new URL can take a few hours to work.
1. For a sandbox app, turn on **Use Sandbox** in Consume.
1. In the **Scopes** field in Consume, add `openid`, along with any others you need, such as `profile` or `email`.

PayPal reviews **Log in with PayPal** for live apps, which can take a few weeks. Sandbox apps don’t need a review.


## Pinterest
Follow the below steps to connect to the Pinterest API.

### Connect to the Pinterest API
1. Go to <a href="https://developers.pinterest.com/apps" target="_blank">Pinterest</a> and login to your account.
1. Click the **Create app** button.
1. Fill the form with appropriate information and click the **Create** button.
1. Copy the **App ID** from Pinterest and paste in the **Client ID** field in Consume.
1. Copy the **App Secret** from Pinterest and paste in the **Client Secret** field in Consume.
1. Scroll down to the **Platforms** section. 
1. In the **Redirect URIs** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save Settings** button.


## Pipedrive
Follow the below steps to connect to the Pipedrive API.

### Connect to the Pipedrive API
1. Go to <a href="https://www.pipedrive.com/" target="_blank">Pipedrive</a> and login to your account.
1. Go to the <a href="https://app.pipedrive.com/developer-hub" target="_blank">Developer Hub</a>.
1. Click the **Create an app** button and choose the type of app to create.
1. In the **Basic info** tab, enter the value from the **Redirect URI** field in Consume in the **Callback URL** field.
1. Fill in the rest of the form details and save the app.
1. Go to the **OAuth & access scopes** tab, and choose the scopes you need.
1. Copy the **Client ID** from Pipedrive and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Pipedrive and paste in the **Client Secret** field in Consume.

Pipedrive recommends using your company’s own address for requests. For a client with the handle `pipedrive`, use the full address, such as `craft.consume.fetchData('pipedrive', 'GET', 'https://my-company.pipedrive.com/api/v1/deals')`.


## Reddit
Follow the below steps to connect to the Reddit API.

### Connect to the Reddit API
1. Go to <a href="https://www.reddit.com/prefs/apps" target="_blank">Reddit</a> and login to your account.
1. Click the **are you a developer? create an app...** button.
1. In the **ARedirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from Reddit and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Reddit and paste in the **Client Secret** field in Consume.
1. In the **User Agent** field in Consume, enter a user agent that names your app and Reddit account, such as `web:my-app:1.0 (by /u/username)`.


## Salesforce
Follow the below steps to connect to the Salesforce API.

### Connect to the Salesforce API
1. Go to <a href="https://www.salesforce.com" target="_blank">Salesforce</a> and login to your account.
1. In the main menu, on the top-right, click the **Settings** icon and select **Setup**.
1. In the left-hand sidebar, click on **Apps** → **App Manager**.
1. Click the **New Connected App** button.
1. Fill out all required fields.
1. In the **API (Enable OAuth Settings)** section, tick the **Enable OAuth Settings** checkbox.
    - In the **Callback URL** field, enter the value from the **Redirect URI** field in Consume.
    - In the **Selected OAuth Scopes** field, select the following permissions from the list and click **Add** arrow button:
        - **Manage user data via APIs (api)**
        - **Access unique user identifiers (openid)**
        - **Perform requests at any time (refresh_token, offline_access)**
    - Untick **Require Proof Key for Code Exchange (PKCE) Extension for Supported Authorization Flows**.
    - Tick **Require Secret for Web Server Flow**.
    - Untick **Require Secret for Refresh Token Flow**.
1. Click the **Save** button.
1. Copy the **Consumer Key** from Salesforce and paste in the **Client ID** field in Consume.
1. Copy the **Consumer Secret** from Salesforce and paste in the **Client Secret** field in Consume.
1. Click on the **Manage** button.
1. Click on the **Edit Policies** button.
1. In the **OAuth policies** section:
    - In the **Permitted Users** field, select **All users may self-authorize**.
    - In the **IP Relaxation** field, select **Relax IP restrictions**.
    - In the **Refresh Token Policy** field, select **Refresh token is valid until revoked**.
1. In the **Session Policies** section:
    - Untick **High assurance session required**.
1. Click the **Save** button.
1. In the **Scopes** field in Consume, add `api`, `openid` and `refresh_token` in separate rows. Without `refresh_token`, the connection can’t be refreshed and you’ll need to reconnect when the Salesforce session ends.


## Shopify
Follow the below steps to connect to the Shopify API.

### Connect to the Shopify API
1. Go to <a href="https://www.shopify.com/partners" target="_blank">Shopify</a> and login to your account.
1. Navigate to **Apps** in the sidebar.
1. Click the **Create App** button.
1. Click the **Create App Manually** button, and give your app a name.
1. Copy the **Client ID** from Shopify and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Shopify and paste in the **Client Secret** field in Consume.
1. In the **Shop Subdomain** field in Consume, enter the first part of your store’s `.myshopify.com` domain, such as `my-store`.

The **Use Expiring Tokens** setting is on for new clients. Shopify requires expiring tokens for apps created on or after 1 December 2026, and for all public apps from 1 January 2027. The setting is off for clients saved before Consume had it. To use expiring tokens with one of those, turn it on, save, and connect the client again.

With this setting on, use a separate Shopify app for each site or environment. Connecting the same app and shop from two sites disconnects the first one.


## Slack
Follow the below steps to connect to the Slack API.

### Connect to the Slack API
1. Go to the <a href="https://api.slack.com/apps?new_app=1" target="_blank">Slack App Center</a>.
1. Create a new app, by entering an **App Name** and **Development Slack Workspace**.
1. In the left-hand sidebar, under **Settings**, click **Basic Information**.
1. Under the **App Credentials** section, copy the **Client ID** and **Client Secret** values and paste into the fields below.
1. In the left-hand sidebar, under **Features**, click **OAuth & Permissions**.
1. In the section **Redirect URLs**, click the **Add New Redirect URL** button and enter the value from the **Redirect URI** field in Consume.
1. Then click the **Add** button, then click the **Save URLs** button.


## Snapchat
Follow the below steps to connect to the Snapchat API.

### Connect to the Snapchat API
1. Go to <a href="https://business.snapchat.com/" target="_blank">Snapchat</a> and login to your account.
1. Click the **Business Details** on the left-hand sidebar.
1. Click the **OAuth App** button.
1. Fill in the form details.
1. In the **Snap Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Snap Client ID** from Snapchat and paste in the **Client ID** field in Consume.
1. Copy the **Snap Client Secret** from Snapchat and paste in the **Client Secret** field in Consume.


## SoundCloud
Follow the below steps to connect to the SoundCloud API.

### Connect to the SoundCloud API
1. Go to <a href="https://soundcloud.com/you/apps" target="_blank">SoundCloud</a> and login to your account.
1. Click the **Sign up for a new app** button.
1. Fill in the form details.
1. Click the **Register** button.
1. Copy the **Client ID** from SoundCloud and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from SoundCloud and paste in the **Client Secret** field in Consume.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save App** button.


## Spotify
Follow the below steps to connect to the Spotify API.

### Connect to the Spotify API
1. Go to <a href="https://developer.spotify.com/dashboard/applications" target="_blank">Spotify</a> and login to your account.
1. Click the **Create new App** button.
1. Fill in all information as appropriate and click the **Next** button.
1. Copy the **Client ID** from Spotify and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Spotify and paste in the **Client Secret** field in Consume.
1. Click the **Edit Settings** button. 
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.


## Square
Follow the below steps to connect to the Square API.

### Connect to the Square API
1. Go to <a href="https://developer.squareup.com" target="_blank">Square</a> and login to your account.
1. Click the **Add Application** button.
1. Enter the **Application Name** and click on the **Save** button.
1. Go to the **OAuth** tab in the left section.
1. In the **Redirect URL** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Application ID** from Square and paste in the **Client ID** field in Consume.
1. Copy the **Application Secret** from Square and paste in the **Client Secret** field in Consume.


## StackExchange
Follow the below steps to connect to the StackExchange API.

### Connect to the StackExchange API
1. Go to <a href="https://stackapps.com/apps/oauth/register" target="_blank">StackExchange</a> and login to your account.
1. Fill in the form details.
1. In the **Application Website** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Register Your Application** button.
1. Copy the **Client ID** from StackExchange and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from StackExchange and paste in the **Client Secret** field in Consume.


## Strava
Follow the below steps to connect to the Strava API.

### Connect to the Strava API
1. Go to <a href="https://developers.strava.com" target="_blank">Strava</a> and login to your account.
1. Select **Create & Manage Your App** to create a new App.
1. In the **Authorization Callback Domain** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Create** button.
1. Copy the **Client ID** from Strava and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Strava and paste in the **Client Secret** field in Consume.


## Stripe
Follow the below steps to connect to the Stripe API.

### Connect to the Stripe API
1. Go to your <a href="https://dashboard.stripe.com/account/apikeys" target="_blank">Stripe API Keys</a> page in your Stripe dashboard.
1. On the top-right of your screen, ensure the **Test Mode** lightswitch is in the **off** position if you wish to use Live details, or **on** if you wish to use Test details.
1. On the top-right of your screen, click **Developers**.
1. On the left-hand sidebar, click **API Keys**.
1. Copy the **Secret Key** from Stripe and paste in the **Client Secret** field in Consume.
1. Go to your <a href="https://dashboard.stripe.com/settings/connect/onboarding-options/oauth" target="_blank">Connect OAuth settings</a> and enable OAuth.
1. Add the value from the **Redirect URI** field in Consume as a redirect URI.
1. Copy the client ID, which starts with `ca_`, from Stripe and paste in the **Client ID** field in Consume. Test and live details have different client IDs.
1. In the **Scopes** field in Consume, add `read_write`. Stripe shows an error for anything else.


## SugarCRM
The SugarCRM client can’t connect at the moment. SugarCRM needs your server’s address, along with the username and password of an account, and the client doesn’t have fields for these yet.


## TikTok
Follow the below steps to connect to the TikTok API.

### Connect to the TikTok API
1. Go to <a href="https://developers.tiktok.com/" target="_blank">TikTok</a> and login to your account.
1. On the top right corner click on **Manage apps** then click on the **Connect an app** option.
1. Find the **Configuration** section complete all applicable fields.
1. For **Platform** enable the **Configure for Web** option then enter your website URL into the **Website URL** field.
1. Click on the **Save changes** button.
1. Click on **+Add products** on the left hand menu then add the **Login Kit** product, and press the **Done** button.
1. At the left hand menu click on the **Login Kit** option under **Products**.
1. Enter your **Terms of Service** and **Privacy Policy** URLs.
1. Enter your domain name into the **Redirect domain** field.
1. Scroll up and click on the **Save** changes button.
1. Click on the **Submit for review** button on the top right corner.
1. Provide as much detail to TikTok about the purpose of this app. It will be required for approval.
1. Press the **Submit** button.
1. Wait for your App to be approved, which may take a few days.
1. Once the **Status** is **Live in production**, you'll have access to **Client Key** and **Client Secret**
1. Copy the **Client Key** from TikTok and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from TikTok and paste in the **Client Secret** field in Consume.


## Trello
Follow the below steps to connect to the Trello API.

### Connect to the Trello API
1. Go to <a href="https://trello.com/apps/admin" target="_blank">Trello's app admin</a> and login to your account. Trello may ask you to accept its developer agreement the first time.
1. Click the **New** button.
1. Select the option for an app that doesn't use Power-Up capabilities, as Trello limits Power-Ups to a single workspace.
1. Fill in the rest of your app details and click the **Create** button.
1. Click the **OAuth 2.0** tab and set the security type to confidential.
1. Under **Callback URLs**, enter the value from the **Redirect URI** field in Consume and click **Add**.
1. Under **Scopes**, select `read:member:trello`, along with any others your requests need, such as `read:board:trello` to read boards, lists and cards, or `write:board:trello` to create and update them.
1. Click the **Save** button.
1. Copy the **Client ID** from Trello and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Trello and paste in the **Client Secret** field in Consume.
1. Add those other scopes to the **Scopes** field in Consume. `read:member:trello` is always included, so you can leave it out.

Trello ends a connection that hasn't been used for 90 days, and you'll need to connect again if that happens.


## Trustpilot
Follow the below steps to connect to the Trustpilot API.

### Connect to the Trustpilot API
1. Go to <a href="https://businessapp.b2b.trustpilot.com/integrations/developers" target="_blank">Trustpilot</a> and login to your account.
1. Navigate to **Integrations** → **Developers**.
1. Click the **APIs** button.
1. Fill in the form details.
1. In the **Redirect URIs** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Create Application** button.
1. Copy the **API Key** from Trustpilot and paste in the **Client ID** field in Consume.
1. Copy the **Secret** from Trustpilot and paste in the **Client Secret** field in Consume.


## Tumblr
Follow the below steps to connect to the Tumblr API.

### Connect to the Tumblr API
1. Go to <a href="https://www.tumblr.com/docs/en/api/v2" target="_blank">Tumblr</a> and login to your account.
1. Click the **Register an Application** button.
1. Fill in your app details.
1. In the **Default Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **OAuth Consumer Key** from Tumblr and paste in the **Client ID** field in Consume.
1. Copy the **Secret Key** from Tumblr and paste in the **Client Secret** field in Consume.
1. In the **Scopes** field in Consume, add `basic`, and `write` if you need it, along with `offline_access` so the connection can be refreshed without reconnecting.


## Twitch
Follow the below steps to connect to the Twitch API.

### Connect to the Twitch API
1. Go to <a href="https://dev.twitch.tv/console/apps/create" target="_blank">Twitch</a> and login to your account.
1. Your account must first have **Two Factor Authentication** enabled.
1. Go to your account settings, and click the **Settings & Privacy** menu item.
1. Follow the guide to enable **Two-Factor Authentication**.
1. Once completed, go back to <a href="https://dev.twitch.tv/console/apps/create" target="_blank">Twitch Developers</a>
1. Click the **Application** menu item, then click the **Register Your Application** button.
1. Fill out any required fields. For **Category**, choose **Website Integration**.
1. In the **Authorized Redirect URLs** field, enter the value from the **Redirect URI** field in Consume.
1. Click **Create Button**.
1. Click the **Manage** button on the newly created app.
1. Copy the **Client ID** from Twitch and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Twitch and paste in the **Client Secret** field in Consume.


## Twitter
Follow the below steps to connect to the Twitter API.

### Connect to the Twitter API
1. Go to <a href="https://developer.twitter.com/en/apps" target="_blank">Twitter</a> and login to your account.
1. Click the **Create project** button.
1. Enter the **Name** for your project and click the **Next** button.
1. Select the **Use case** from the dropdown list.
1. Enter the **Description** for your project and click the **Next** button.
1. Click the **Create a new App** button.
1. Enter the **App Name** and click the **Complete** button to create the application.
1. Go to **App settings**.
1. Click the **Edit** button for **Authentication settings**.
1. Fill in the form details.
    - **App permissions** set to **Read**
    - **Request email from users** is enabled
    - **Type of App** set to **Web App, Automated App or Bot**
    - In the **Callback URI / Redirect URL** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save** button.
1. Click the **Keys & Tokens** tab.
1. Under **Client ID**, copy the **Client ID** from Twitter and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Twitter and paste in the **Client Secret** field in Consume.
1. If you add scopes to the **Scopes** field in Consume, include `offline.access` so the connection can be refreshed without reconnecting. The defaults include it, but your own scopes replace them.


## Uber
Follow the below steps to connect to the Uber API.

### Connect to the Uber API
1. Go to <a href="https://developer.uber.com/dashboard/create" target="_blank">Uber</a> and login to your account.
1. Click the **Create Application** button.
1. Fill in the form details and finish the application process.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Application ID** from Uber and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Uber and paste in the **Client Secret** field in Consume.
1. In the **Scopes** field in Consume, add the scopes your requests need, along with `offline_access` so the connection can be refreshed without reconnecting.


## Unsplash
Follow the below steps to connect to the Unsplash API.

### Connect to the Unsplash API
1. Go to <a href="https://unsplash.com/oauth/applications" target="_blank">Unsplash</a> and login to your account.
1. Click the **New Application** button.
1. Agree to the terms and fill in the form details.
1. Copy the **Access Key** from Unsplash and paste in the **Client ID** field in Consume.
1. Copy the **Secret key** from Unsplash and paste in the **Client Secret** field in Consume.
1. In the **Redirect URI** field, enter the value from the **Redirect URI** field in Consume.


## Vend
Follow the below steps to connect to the Vend API.

### Connect to the Vend API
1. Go to <a href="https://developers.vendhq.com/applications" target="_blank">Vend</a> and login to your account.
1. Navigate to **Applications**.
1. Click the **Add Application** button.
1. In the **Redirect URL** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save Application** button.
1. Copy the **Client ID** from Vend and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Vend and paste in the **Client Secret** field in Consume.
1. Copy your **Store Name** from Vend in the **Store Name** field in Consume.


## Vimeo
Follow the below steps to connect to the Vimeo API.

### Connect to the Vimeo API
1. Go to <a href="https://developer.vimeo.com/apps" target="_blank">Vimeo</a> and login to your account.
1. Click the **Create App** button.
1. Fill the form with appropriate information and click the **Create app** button.
1. Copy the **Client ID** from Vimeo and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Vimeo and paste in the **Client Secret** field in Consume.
1. In the **Callback URL** field, enter the value from the **Redirect URI** field in Consume.


## Vkontakte
Follow the below steps to connect to the Vkontakte API.

### Connect to the Vkontakte API
1. Go to <a href="https://vk.com/apps?act=manage" target="_blank">Vkontakte</a> and login to your account.
1. Click the **Create app** button.
1. Enter the **Title** for your App and select **Website** as the platform. Populate all other fields as applicable.
1. Click the **Upload app** button.
1. Click **Settings** on the left-hand menu.
1. In the **Authorized redirect URI** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save** button.
1. Copy the **App ID** from Vkontakte and paste in the **Client ID** field in Consume.
1. Copy the **Secure Key** from Vkontakte and paste in the **Client Secret** field in Consume.


## WeChat
Follow the below steps to connect to the WeChat API.

### Connect to the WeChat API
1. Go to <a href="https://open.weixin.qq.com/" target="_blank">WeChat</a> and login to your account.
1. Navigate to **Applications**.
1. Click the **Create a New App** button.
1. Fill in the form details.
1. Click the **Next** button.
1. In the **Authorization Callback URL** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Download** link to download the WeChat registration form.
1. Print the downloaded WeChat registration form, fill the form, save or scan the signed version. Upload this to your registration.
1. Copy the **Client ID** from WeChat and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from WeChat and paste in the **Client Secret** field in Consume.


## Weibo
Follow the below steps to connect to the Weibo API.

### Connect to the Weibo API
1. Go to <a href="https://open.weibo.com/developers/" target="_blank">Weibo</a> and login to your account.
1. Navigate to **Website Access**.
1. Click the **Instant Access** button.
1. Fill in the form details.
1. Click the **Create** button.
1. Click the **Advanced settings** tab and click the **Edit** button.
1. In the **Authorization callback page field** field, enter the value from the **Redirect URI** field in Consume.
1. Navigate to **Basic Settings**.
1. Copy the **App Key** from Weibo and paste in the **Client ID** field in Consume.
1. Copy the **App Secret** from Weibo and paste in the **Client Secret** field in Consume.


## Yahoo
Follow the below steps to connect to the Yahoo API.

### Connect to the Yahoo API
1. Go to <a href="https://developer.yahoo.com/apps/" target="_blank">Yahoo</a> and login to your account.
1. Click on the **Create an App** button on the top right corner.
1. Fill the **Application Name**, **Description** and **Home Page URL** fields.
1. In the **Redirect URI(s)** field, enter the value from the **Redirect URI** field in Consume.
1. Under **OAuth Client Type** choose the **Confidential Client** option.
1. Under the **API Permissions**, select **OpenID Connect Permissions** with both **Email** and **Profile** enabled.
1. Click the **Create App** button.
1. Copy the **Client ID** from Yahoo and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Yahoo and paste in the **Client Secret** field in Consume.


## Yelp
Yelp’s API uses an API key instead of OAuth, so the Yelp OAuth client can’t connect. Use a **Credentials** client instead.

### Connect to the Yelp API
1. Go to <a href="https://www.yelp.com/developers" target="_blank">Yelp</a> and login to your account.
1. Create an app, and copy its **API Key**.
1. In Consume, create a new **Credentials** client.
1. In the **URL** field, enter `https://api.yelp.com/v3/`.
1. In the **Headers** field, add a row with `Authorization` as the **Key**, and `Bearer` followed by a space and your API key as the **Value**.

For a client with the handle `yelp`, search for businesses with `craft.consume.fetchData('yelp', 'GET', 'businesses/search', { query: { location: 'Melbourne' } })`.


## Zendesk
Follow the below steps to connect to the Zendesk API.

### Connect to the Zendesk API
1. Go to <a href="https://www.zendesk.com/login" target="_blank">Zendesk</a> and login to your account.
1. Navigate to **Admin** → **API**.
1. Click the **OAuth Clients** tab on the **Channels/API** page.
1. Click the plus icon (+) on the right side of the client list.
1. In the **Redirect URLs** field, enter the value from the **Redirect URI** field in Consume.
1. Click the **Save** button.
1. Copy the **Unique Identifier** from Zendesk and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Zendesk and paste in the **Client Secret** field in Consume.


## Zoho
Follow the below steps to connect to the Zoho API.

### Connect to the Zoho API
1. Go to <a href="https://accounts.zoho.com/developerconsole" target="_blank">Zoho API Console</a> and login to your account.
1. Click the **Add Client** button.
1. Click **Server-based Applications**.
1. In the **Authorized Redirect URIs** field, enter the value from the **Redirect URI** field in Consume.
1. Copy the **Client ID** from Zoho and paste in the **Client ID** field in Consume.
1. Copy the **Client Secret** from Zoho and paste in the **Client Secret** field in Consume.
1. Be sure to also change your **Data Center** value to match the data center your Zoho account is on.
