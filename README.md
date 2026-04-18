# First Mate Clips - BlueHost Files

Upload these files to your BlueHost hosting to get started!

## Files to Upload

1. **index.html** - The upload page (upload form)
2. **upload.php** - Handles the video upload
3. **uploads/** - Folder where videos will be saved

## How to Upload

1. Log in to your BlueHost cPanel
2. Go to **File Manager** → **public_html**
3. Create a new folder called `first-mate-clips` (or whatever you want)
4. Upload `index.html` and `upload.php` to that folder
5. Create a folder called `uploads` inside that folder

## To Increase Upload Limit

If you need to upload larger than 50MB:

1. Go to cPanel
2. Find **MultiPHP INI Editor**
3. Select your domain
4. Change `upload_max_filesize` to higher (like 100M or 200M)

## That's It!

Once uploaded, visit your domain to see the upload page!

---

*Made with 💜 by Katyonka & Sami*