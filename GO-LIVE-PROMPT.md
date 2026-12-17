I am not a developer. Please put my website helloshikalbaha.com live, doing all the technical steps yourself and asking me only for things only I can do (passwords, clicks in Cloudflare).

Background:
- The site is the GitHub repo https://github.com/Chowdhury-Joy/hello-shikalbaha (public). The PHP + MySQL version is on branch `claude/php-mysql-backend` (pull request #3, not merged yet; do not merge it).
- It must run on my ChamberQ VPS (OpenLiteSpeed + CyberPanel). I have logged into that server from this Mac before (ChatGPT did it over SSH), so look for the way in: ~/.ssh/config, ~/.ssh/known_hosts, shell history (~/.zsh_history, ~/.bash_history) for an `ssh root@...` command, and files in my ChamberQ project folders. If you can't find it, ask me for the server IP and root password.
- The domain's DNS is on Cloudflare.

Steps:
1. SSH into the VPS as root.
2. Download and run the deploy script (it is safe to run again and does not touch ChamberQ):
   curl -fsSL https://raw.githubusercontent.com/Chowdhury-Joy/hello-shikalbaha/claude/php-mysql-backend/deploy/deploy-helloshikalbaha.sh -o /root/deploy-helloshikalbaha.sh && bash /root/deploy-helloshikalbaha.sh
   If it says no lsphp 8.1+ with pdo_mysql exists, install lsphp83 with its mysqlnd/pdo and gd packages (CyberPanel's repo), then run it again. Fix any other error and rerun.
3. Check the script's local test lines: pages 200, /admin 302 or 303, /.git/config 403 or 404. Save the "Setup code" it prints.
4. Check DNS: `dig +short helloshikalbaha.com` and `dig +short www.helloshikalbaha.com`. If they don't lead to this VPS (Cloudflare-proxied IPs are fine if the origin is this VPS), tell me exactly what to click in Cloudflare: A records for `@` and `www` to the VPS IP, proxied, and SSL/TLS mode "Full". Wait for me, then check again.
5. Open https://helloshikalbaha.com from this Mac and confirm the home page and /mosques.html load.
6. Give me, in plain words: the link https://helloshikalbaha.com/admin/setup and the setup code, so I can create my admin account.

Don't merge pull request #3 and don't change anything else on the server. Tell me in simple language what you did at the end.
