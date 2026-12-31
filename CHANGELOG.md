# Changelog

## Unreleased

### Fixed
- Fixed code that’s deprecated in PHP 8.4 and later.

## 2.1.0 - 2026-12-28

### Added
- Added a **Use Expiring Tokens** setting to Shopify clients. Shopify requires these tokens for apps created on or after 1 December 2026, and for all public apps from 1 January 2027. It’s on for new clients and off for existing ones, so turn it on and connect again if your app needs it. Read the [Shopify docs](https://verbb.io/craft-plugins/consume/docs/v2/providers/all-providers#shopify) if the same app is used on more than one site.
- Added a message when a **Query String** or **Headers** name is used twice on a Credentials client. Only the last one used to be saved.

### Changed
- Empty results from GET requests are now cached, like any other result.
- `fetchData()` now treats `get` the same as `GET`, so the result is cached.
- A blank **Cache Duration** now uses the default of one hour. It used to keep data for as long as the cache allowed, which `0` still does.
- Deleting an OAuth client now deletes its stored token as well.
- The log now says when a client couldn’t be used because it’s missing, disabled or not connected.
- The `consume/tokens/refresh` command now fails when the token wasn’t refreshed, including for clients that have no refresh token. Check any scheduled jobs that use it.
- `xml` and `csv` formats are now converted to an array for OAuth clients, as they are for Credentials clients. If your template converts the text itself, remove that step. ([#25](https://github.com/verbb/consume/issues/25))
- CSV columns with a full stop in their heading now keep that heading, instead of being split into nested values.
- Settings in `config/consume.php` that a client’s provider doesn’t have are now ignored, with a warning in the log. They used to cause an error, such as after changing a client’s provider.
- The Clients table can now be translated.
- Improved the Auth0 **Account** instructions for tenants on `us.auth0.com`.
- Updated the docs for connecting [Instagram](https://verbb.io/craft-plugins/consume/docs/v2/providers/all-providers#instagram), and for providers that need a full address or no longer support this kind of connection, such as Fitbit and Yelp.
- Updated the minimum Auth requirement to `2.2.1`.
- Updated Plugin Kit to 2.6.2 and the frontend build toolchain to Vite 8.4.6.

### Fixed
- Fixed a high-severity cross-site scripting vulnerability.
- Fixed Generic OAuth clients being unable to connect with the Authorization Code grant. If you have a custom client type that extends the Generic one and calls `getAuthorizationUrl()` to read the setting, use `App::parseEnv($this->authorizationUrl)` instead.
- Fixed OAuth clients with no scopes set requesting an empty scope instead of the provider’s default scopes.
- Fixed all GET requests failing when **Cache Duration** was saved as a number of seconds.
- Fixed Credentials clients breaking after removing the first **Query String** or **Headers** row, or saving a blank **Headers** row. Also fixed an error when a `beforeSaveClient` listener added a header or query param by name.
- Fixed being unable to save an enabled Apple client.
- Fixed Mastodon clients being unable to connect. Enter your server’s address in the new **Instance URL** field.
- Fixed Marketo clients being unable to connect. Enter your account’s address in the new **API Domain** field.
- Fixed Reddit clients being unable to connect. Enter a user agent in the new **User Agent** field.
- Fixed WeChat clients being unable to connect.
- Fixed Shopify clients being unable to connect when **Shop Subdomain** isn’t a full domain.
- Fixed Azure clients being unable to connect when **Tenant** is blank.
- Fixed Generic OAuth clients being unable to connect with the Password grant.
- Fixed Shopify, Slack and TikTok clients joining multiple scopes with a space instead of a comma.
- Fixed the Docusign **Use Sandbox** setting having no effect.
- Fixed PayPal and Docusign clients failing when the **Use Sandbox** environment variable isn’t set.
- Fixed some clients being unable to connect while the system is offline.
- Fixed being sent to the login page after connecting a client when `sameSiteCookieValue` is `Strict`, except on sites that use `headlessMode` or an empty `cpTrigger`.
- Fixed the **Connect** button staying available after changing a client’s scopes without saving.
- Fixed Connect and Disconnect being able to change another client after saving with a handle that’s already taken.
- Fixed OAuth clients being disconnected when they were saved with no change to their connection settings.
- Fixed `enabled` in a client’s `config/consume.php` settings being ignored when fetching data.
- Fixed query params in an endpoint being dropped, and `query` strings failing, for Credentials clients with their own **Query String** values.
- Fixed options passed with an OAuth client’s handle, such as `headers` and `query`, being ignored.
- Fixed text captured with `{% set %}` being left out of a request’s query string or form data.
- Fixed Salesforce and Square requests failing when given a relative endpoint.
- Fixed OAuth token and account requests ignoring the `httpProxy` setting and `config/guzzle.php`.
- Fixed Credentials clients failing when **HTTP Authentication** has a username but no password, or sending them swapped when `httpAuth` lists the password first.
- Fixed **Query String** names that start with `$`, such as `$limit`, being sent without a name.
- Fixed a value of `0` in a Credentials client’s **Query String** or **Headers** being lost when the client is saved again.
- Fixed environment variables set to `true` or `false` being sent as `1`, `0` or an empty header.
- Fixed a trailing slash being removed from a Credentials client’s **URL**.
- Fixed endpoints with a colon in the first part, such as `places:searchText`, not being fetched.
- Fixed XML attributes such as long IDs, versions and prices being changed when they look like numbers.
- Fixed OAuth clients returning `null` when a response is a number or boolean.
- Fixed `includeErrorResponse` throwing an error when the response isn’t in the expected format.
- Fixed `includeErrorResponse` returning `null` for OAuth clients when the API reports an error with a 200 status.
- Fixed an error when reading a cached response fetched with `format: 'raw'`.
- Fixed error responses being cached when `http_errors` is `false`.
- Fixed requests no longer being cached in long-running processes after a client is saved or caches are cleared.
- Fixed the `sink` option throwing an error or writing nothing when caching is enabled.
- Fixed `HEAD` requests being rejected for files over the **Maximum Response Size**.
- Fixed an error on the Clients page when a client’s type no longer exists.
- Fixed an error on the settings page when `cacheDuration` was set to a `DateInterval` object.
- Fixed a database error when saving a client with a name or handle over 255 characters.
- Fixed being able to save a client with the handle `new`, which couldn’t be opened again.
- Fixed the new client form showing a **Delete** option that couldn’t work.
- Fixed a client’s dates being shown as the current time after a validation error.
- Fixed the menu beside **Save** on client edit pages not being usable with a keyboard.
- Fixed missing warnings for client fields set in `config/consume.php`.

## 2.0.27 - 2026-12-19

### Changed
- Updating now adds Auth’s new index to its token table, so finding a connected account’s token stays fast on sites with many stored tokens.
- Update the minimum Auth requirement to `2.2.0`.

### Fixed
- Fixed the Trello client being unable to connect. It now uses Trello’s OAuth 2 (through Auth), so create a new Trello app with an OAuth 2.0 client, replace the client ID and secret, and connect again, as described in the [Trello docs](https://verbb.io/craft-plugins/consume/docs/v2/providers/all-providers#trello).

## 2.0.26 - 2026-12-11

### Added
- Added a Microsoft Entra client for connecting to the Microsoft Graph API with work, school or personal Microsoft accounts. ([#24](https://github.com/verbb/consume/issues/24))

## 2.0.25 - 2026-11-24

### Added
- Added a getting-started screen to the Clients page when no clients exist, with a button to create a credentials or OAuth client.

## 2.0.24 - 2026-11-01

### Fixed
- Fixed saving a client with a handle that is already in use throwing a database error instead of showing a validation error.
- Fixed changes made by `beforeFetchData` event handlers to the client options, method, URI or request options being ignored.
- Fixed error responses from `includeErrorResponse` being cached and returned to later requests for the same data.
- Fixed failed GET requests being sent twice when caching is enabled.

## 2.0.23 - 2026-10-22

### Changed
- Updated the frontend build toolchain to Vite 8.3.4.

## 2.0.22 - 2026-10-07

### Changed
- Require Verbb Base 3.0.20 or later so shared control-panel layouts use the current asset bundle namespace. ([verbb-base#3](https://github.com/verbb/verbb-base/issues/3))

## 2.0.21 - 2026-10-05

### Changed
- Reject custom OAuth 1 clients that cannot enforce response size limits.

### Fixed
- Fixed a vulnerability affecting disabled client enforcement.
- Fixed a vulnerability affecting cached client response lifecycle.
- Fixed a vulnerability affecting upstream response handling.

## 2.0.20 - 2026-10-02

### Changed
- Updated the required version of `verbb/base` to 3.0.19.

### Fixed
- Fixed a high-severity authorization vulnerability.
- Invalidate saved OAuth tokens when client connection settings change.
- Validate Zendesk subdomains and Vend store names before constructing OAuth endpoints.

## 2.0.19 - 2026-09-30

### Changed
- Route plugin settings through the plugin’s authorized settings controller.

### Fixed
- Fixed a high-severity authorization vulnerability. ([GHSA-4xxf-c7hg-7228](https://github.com/verbb/consume/security/advisories/GHSA-4xxf-c7hg-7228))
- Fixed a moderate-severity information disclosure vulnerability.
- Fixed OAuth callback transaction validation.
- Fixed authorization for connecting and disconnecting OAuth clients. ([GHSA-4xxf-c7hg-7228](https://github.com/verbb/consume/security/advisories/GHSA-4xxf-c7hg-7228))
- Fixed OAuth callback redirects being evaluated as Twig templates.

## 2.0.18 - 2026-09-14

### Changed
- Align documentation filenames with page titles and update internal links.
- Updated documentation for clearer, more consistent guidance.
- Clarified optional PHP configuration with focused examples and linkable setting details.

## 2.0.17 - 2026-09-13

### Changed
- Normalize plugin settings.

## 2.0.16 - 2026-07-15

### Fixed
- Fix cache keys differing for equivalent requests when using Consume-only options like `includeErrorResponse`, or when passing a client handle as a string vs an array.

## 2.0.15 - 2026-06-20

### Fixed
- Fix an issue where `format: 'raw'` would fail for OAuth client requests that return already-parsed string content.

## 2.0.14 - 2026-05-30

### Fixed
- Fix an issue where client scopes aren’t normalized.

## 2.0.13 - 2026-05-14

### Changed
- Update `fetchData()` logic to set the cache data for requests.

## 2.0.12 - 2026-05-03

### Changed
- Bump `verbb/auth` to allow `firebase/php-jwt` 7.x.

## 2.0.11 - 2026-03-28

### Added
- Add the ability to override the default Redirect URI as a plugin setting.

## 2.0.10 - 2026-02-07

### Fixed
- Fix a redirect error when connecting to a client in the control panel.
- Fix an error when creating a new client.

## 2.0.9 - 2026-01-23

### Changed
- Bump `verbb/auth`.

## 2.0.8 - 2025-11-06

### Added
- Add better trace information for logging when connecting to OAuth provider.

## 2.0.7 - 2025-09-16

### Added
- Add username and password to Generic OAuth client settings.

### Fixed
- Fix “Authorization URL” and “Token URL” from being shown for a “Client Credentials” type client.
- Fix error handling for duplicate-named clients.

## 2.0.6 - 2025-08-13

### Added
- Add support for `raw` response handling for requests.

## 2.0.5 - 2025-07-18

### Changed
- Update `symfony/property-access` and `symfony/serializer` dependency.

## 2.0.4 - 2025-07-18

### Changed
- Update English translations.
- Update status indicator.

## 2.0.3 - 2025-04-12

### Changed
- Update GitHub, GitLab and PayPal provider classes to be proper case.

## 2.0.2 - 2025-02-03

### Added
- Add CA to Zoho domains.
- Add `consume/tokens/refresh` console command.

### Fixed
- Fix backward compatibility check for custom clients and proxy field setting support.
- Fix status indicators.
- Fix deleting a client not working from the editing client interface.

## 2.0.1 - 2024-07-21

### Changed
- Update English translations.

### Fixed
- Fix Generic OAuth provider now parsing .env variables for Auth/Token/API URLs.

## 2.0.0 - 2024-05-13

### Added
- Add improved session-handling for authorization and callback methods, to improve failed sessions in some cases.

### Changed
- Now requires PHP `8.2.0+`.
- Now requires Craft `5.0.0+`.

## 1.0.18 - 2026-05-03

### Changed
- Bump `verbb/auth` to allow `firebase/php-jwt` 7.x.

## 1.0.17 - 2025-09-16

### Added
- Add username and password to Generic OAuth client settings.

### Fixed
- Fix “Authorization URL” and “Token URL” from being shown for a “Client Credentials” type client.
- Fix error handling for duplicate-named clients.

## 1.0.16 - 2025-08-12

### Added
- Add support for `raw` response handling for requests.

## 1.0.15 - 2025-07-18

### Changed
- Update `symfony/property-access` and `symfony/serializer` dependency.

## 1.0.14 - 2025-07-18

### Changed
- Update English translations.

## 1.0.13 - 2025-02-03

### Added
- Add CA to Zoho domains.

## 1.0.12 - 2024-07-21

### Changed
- Update English translations.

### Fixed
- Fix Generic OAuth provider now parsing .env variables for Auth/Token/API URLs.

## 1.0.11 - 2024-04-29

### Added
- Add support for `headlessMode` redirect URIs.

### Changed
- Update English translations.

## 1.0.10 - 2024-04-05

### Added
- Add improved session-handling for authorization and callback methods, to improve failed sessions in some cases.

## 1.0.9 - 2024-02-08

### Added
- Add `includeErrorResponse` as a request option to allow API errors to be returned in an `error` property.
- Add `Service::EVENT_BEFORE_FETCH_DATA` event to handle before data is fetched. (thanks @markhuot).

### Fixed
- Fix Zoho not working for multiple data centers.

## 1.0.8 - 2023-12-18

### Fixed
- Fix requests not working correctly when either the `uri`, `url` or `baseUri` contained a dot character, or ended in a filename.

## 1.0.7 - 2023-12-17

### Fixed
- Fix requests not working correctly when either the `uri`, `url` or `baseUri` contained a dot character, or ended in a filename.

## 1.0.6 - 2023-12-17

### Added
- Add Fedex client.
- Add the ability to set different grants on generic OAuth clients.

## 1.0.5 - 2023-12-08

### Fixed
- Fix Google offline access type.

## 1.0.4 - 2023-10-05

> {warning} If you are using LinkedIn, your LinkedIn app will need to now include the **Sign In with LinkedIn using OpenID Connect** product.

### Changed
- Change LinkedIn to use new OpenID Connect API.

## 1.0.3 - 2023-05-27

### Added
- Add “Use Sandbox” setting for DocuSign and PayPal.

## 1.0.2 - 2023-04-21

### Fixed
- Fix CP-based generic clients not accepting .env variables for some settings.

## 1.0.1 - 2023-04-21

### Changed
- Change caching behaviour to only cache `GET` requests.

### Fixed
- Fix CP-based clients not having their cache cleared when updated.
- Fix Redirect URI not working correctly for multi-sites.

## 1.0.0 - 2023-02-07

### Added
- Initial release
