# Heroku Deployment Guide

This guide walks through deploying your Laravel application to Heroku.

## Prerequisites

- A Heroku account (signup is free at https://signup.heroku.com/signup/dc)
- Heroku CLI installed on your machine (https://cli.heroku.com/)
- Git configured locally

## Deployment Steps

### 1. Generate Laravel Encryption Key

Generate a valid encryption key for your application:

```bash
php artisan key:generate --show
```

Copy the generated key (it will start with `base64:...`).

### 2. Login to Heroku

```bash
heroku login
```

This will open your browser to authenticate with Heroku.

### 3. Create a New Heroku Application

```bash
heroku create your-app-name
```

Replace `your-app-name` with your desired application name. If you omit the name, Heroku will generate a random one.

### 4. Set Environment Variables

Set your Laravel encryption key:

```bash
heroku config:set APP_KEY=<paste-your-key-here>
```

For production logging via Heroku's log streaming:

```bash
heroku config:set LOG_CHANNEL=errorlog
```

Set any other required environment variables (database credentials, API keys, etc.):

```bash
heroku config:set APP_ENV=production
heroku config:set APP_DEBUG=false
```

### 5. Configure Database (if using a database)

If your app uses a database, provision a database addon:

```bash
heroku addons:create heroku-postgresql:hobby-dev
```

This will automatically set the `DATABASE_URL` environment variable.

### 6. Deploy Your Application

Push your code to Heroku:

```bash
git push heroku main
```

(Replace `main` with your branch name if different)

### 7. Run Database Migrations (if applicable)

```bash
heroku run php artisan migrate:fresh
```

Or if you have a seeder:

```bash
heroku run php artisan migrate:fresh --seed
```

### 8. View Your App

Open your app in the browser:

```bash
heroku open
```

## Monitoring & Logs

View application logs:

```bash
heroku logs --tail
```

View logs for specific dyno types:

```bash
heroku logs --dyno=web --tail
```

## Configuration Details

### What Was Set Up

1. **Procfile**: Tells Heroku to use Apache + PHP with the `public/` directory as the document root
2. **Trust Proxies Middleware**: Configured to trust Heroku's load balancer headers for correct URL generation
3. **Errorlog Channel**: Set up to stream logs through Heroku's logging system instead of file storage (Heroku uses ephemeral filesystem)

### Why These Configurations?

- **Procfile**: Heroku needs explicit instructions on how to run your application
- **Trust Proxies**: Heroku routes all requests through load balancers that set `X-Forwarded-*` headers. These must be trusted for correct URL generation, IP addresses, and HTTPS detection
- **Errorlog**: Heroku's filesystem is ephemeral (resets on dyno restarts), so file-based logging isn't persistent. The errorlog driver logs to stderr which Heroku captures

## Redeploying After Changes

After making code changes:

```bash
git add .
git commit -m "Your commit message"
git push heroku main
```

## Troubleshooting

### App crashes immediately
Check the logs: `heroku logs --tail`

### Encryption key issues
Verify you've set `APP_KEY` correctly with `heroku config` and that it starts with `base64:`

### Database connection errors
For PostgreSQL addon: `heroku addons` should show your database is active
Check `DATABASE_URL` is set: `heroku config | grep DATABASE_URL`

### Git remote not found
Ensure you're in the project directory and have created the app: `git remote -v` should show heroku remote

## Additional Resources

- [Heroku PHP Support](https://devcenter.heroku.com/articles/php-support)
- [Custom PHP Settings](https://devcenter.heroku.com/articles/custom-php-settings)
- [Heroku CLI Reference](https://devcenter.heroku.com/articles/heroku-cli)
