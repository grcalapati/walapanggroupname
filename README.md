Team
- Name: Gedion Calapati | GitHub: grcalapati | Role: Product Owner (does not code)
- Name: Rodic Samonte | GitHub: samonterodic5-cpu | Role: QA / Scrum Master
- Name: Gabriel Ryan Macarasig | GitHub: gabmacarasig-commits | Role: QA / Scrum Master
- Name: Clarisse Jastine Dayrit | GitHub: honeydew0824 | Role: Frontend Developer
- Name: Marc Julian Asi Marcelo | GitHub: AsiMarcelo | Role: Backend Developer
# Costume Club Homepage

A single-page homepage for the Costume Club, built with plain PHP. No frameworks or extra tools are needed yet.

**What you'll see:** when everything is working, your browser will open a simple homepage served from your own computer. Nothing is put online.

PHP is the programming language this site is written in. You need it installed on your computer to view the page.

---

## Team

| Name | GitHub | Role |
| --- | --- | --- |
| Gedion Calapati | grcalapati | Product Owner (does not code) |
| Rodic Samonte | samonterodic5-cpu| QA / Scrum Master |
| Gabriel Ryan Macarasig | gabmacarasig-commits | QA / Scrum Master |
| Clarisse Jastine Dayrit | honeydew0824 | Frontend Developer |
| Marc Julian Asi Marcelo | AsiMarcelo | Backend Developer |

## Requirements

- [PHP 8.5.10 (works on PHP 8.0+)](https://www.php.net/downloads.php)

To check that PHP is installed, open a terminal (see the next section) and type:

```bash
php -v
```

If PHP is installed, you will see a line starting with `PHP` followed by a version number. If you see an error like "php is not recognized," follow [System Environment Setup](#system-environment-setup) below.

## Project structure

```
php-walapanggroupname/
├── index.php      <- the homepage itself
└── README.md      <- this file
```

## Run locally

> **What is a terminal?** A text window where you type commands.
> - **Windows:** click Start, search for "Command Prompt," and open it.
> - **Mac:** press `Cmd + Space`, type "Terminal," and press Enter.

1. In the terminal, go into the project folder. Replace `path/to/php-walapanggroupname` with the real location of the folder on your computer:

   ```bash
   cd path/to/php-walapanggroupname
   ```

2. Start PHP's built-in development server (a small program that shows the site on your own computer):

   ```bash
   php -S localhost:8000
   ```

3. Open <http://localhost:8000> in your browser.

4. When you are done, stop the server by pressing `Ctrl + C` in the terminal.

## Using VS Code

1. Open VS Code and sign in to your GitHub account if it asks you to.
2. Copy the repository URL from GitHub (the green **Code** button).
3. In VS Code, click the **Source Control** icon in the left sidebar (it looks like three dots joined by lines), then click **Clone Repository**.
4. Paste the URL, choose a folder on your computer to save the project in, and click **Open** when VS Code finishes downloading it.
5. Click `index.php` in the file list to view the code.
6. Open VS Code's built-in terminal (menu **Terminal** > **New Terminal**) and run:

   ```bash
   php -S localhost:8000
   ```

7. Open <http://localhost:8000> in your browser.

## Common Issues

- **The page won't load: "port already in use"?** Another program is using that address. Use a different one: `php -S localhost:8080`, then open <http://localhost:8080>.
- **`php` is not recognized (Windows)?** Your computer doesn't know where PHP is. Follow [System Environment Setup](#system-environment-setup) below, then close and reopen the terminal.
- **My edits aren't showing?** Refresh the page. The server reads the file on every request, so you don't need to restart it.
- **Run the project from a different folder?** Use: `php -S localhost:8000 -t path/to/php-walapanggroupname`

> The built-in server is for development only. Do not use it for a real, public website.

## System Environment Setup

Do this only if `php -v` says PHP is not recognized. It tells Windows where PHP is installed.

1. Open File Explorer and find the folder where you downloaded PHP (the name looks like `php-8.X.XX`). Open it so you can see `php.exe` inside.
2. Click the address bar at the top of File Explorer and copy the folder path.
3. Click the Windows Start button and search for **Edit the system environment variables**. Open it.
4. Click the **Environment Variables** button.
5. Under **System variables**, click **Path**, then click **Edit**.
6. Click **New**, then paste the folder path you copied.
7. Click **OK** on every open window to save and close them.
8. Close any open Command Prompt windows, open a new one, and type `php -v`. If you see a PHP version number, you're all set.
