# NexusDB

**NexusDB** adds a provider-configurable phpMyAdmin shortcut to Pelican Panel's native **Server → Databases** page.

**Developer:** FrostProof Hosting  
**Version:** 1.0.0  
**Pelican plugin API:** 1

## What it does

- Adds an **Open phpMyAdmin** action directly to the existing Pelican Databases page.
- Lets each hosting provider configure its own phpMyAdmin URL in the NexusDB plugin settings.
- Preselects the server's first assigned database using phpMyAdmin's standard `db` query parameter.
- Keeps the shortcut hidden when no phpMyAdmin URL is configured.
- Only displays the action to users who have Pelican's `database.read` permission for that server.
- Does not modify Pelican core files or expose database passwords in URLs.

## Important authentication note

NexusDB 1.0.0 is a secure one-click **link integration**, not a universal automatic-login/SSO bridge. phpMyAdmin installations use different authentication configurations. This plugin intentionally does not send database passwords, Pelican credentials, or administrator credentials through query strings.

Customers authenticate using the database credentials and authentication method configured by their hosting provider. Pelican already controls who can view database details through its database permissions.

For true automatic sign-in, a provider must separately configure phpMyAdmin's supported Signon authentication mode and a trusted, one-time SSO bridge. Merely entering a phpMyAdmin URL cannot safely enable SSO. Do not expose phpMyAdmin's root/admin account to customers.

## Provider setup

1. Install NexusDB in Pelican using the Plugins page (Import ZIP, then Install), or use the manual installation process below.
2. Open the NexusDB settings from the Pelican Plugins page.
3. Enter the provider's phpMyAdmin base URL, for example `https://db.example.com/`.
4. Save settings.
5. Open any server, then open **Databases**. Users with `database.read` permission will see **Open phpMyAdmin**.

Each Pelican installation configures its own URL. The plugin does not point customers to FrostProof Hosting's phpMyAdmin by default.

## Manual installation

1. Upload the `nexusdb` folder to the Pelican `plugins` directory (normally `/var/www/pelican/plugins/nexusdb`).
2. From the Pelican installation directory, run:

   ```bash
   php artisan p:plugin:install
   ```

3. Select `nexusdb` if prompted.
4. Configure the phpMyAdmin URL in the plugin settings.

The Pelican queue worker should be running for background plugin installation tasks.

## Configuration via environment

The provider URL is stored as:

```dotenv
NEXUSDB_PHPMYADMIN_URL=https://db.example.com/
```

Leave it empty to hide the customer shortcut.

## Security

- Use HTTPS for phpMyAdmin.
- Do not put usernames, passwords, API keys, or SSO tokens in the configured URL.
- Give customers only their own database credentials and least-privilege database grants.
- Keep Pelican's `database.read` permission restricted to trusted users.
- For automatic SSO, use phpMyAdmin's official Signon mode with a separate, audited bridge and short-lived single-use tokens.

## Compatibility

Built against Pelican's documented plugin API v1 and its native Database resource extension point. Pelican's plugin system and internal extension points can evolve; test on a staging panel before production rollout.
