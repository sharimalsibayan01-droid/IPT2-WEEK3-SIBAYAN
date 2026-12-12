# IPT 2 Week 3 Lab: Mini User Directory from a Public API

**Name:** Sharimal C. Sibayan
**Section:** (3B)

## Part 3 Test Results

| Test | What I did | What my page showed |
|------|-----------|---------------------|
| Wrong URL | Changed `/users` to `/userz` in users.php | Could not load users (status 404). Please try again later. |
| No internet | Turned off Wi-Fi and reloaded users.php | Could not load users (status 0). The request never reached the server. Check your internet. |
| User with no posts | Opened posts.php?userId=999 | This user has no posts. |
| No userId | Opened posts.php | No user selected. (with link back to users.php) |

## Screenshots

### users.php with Company column and links
![users](screenshots/users.png)

### posts.php?userId=1
![posts1](screenshots/POST1.png)

### posts.php?userId=999
![posts999](screenshots/POST999.png)

### newpost.php after a successful POST (201 Created)
![newpost](screenshots/NEWPOST.png)

### Friendly error message: wrong URL (404)
![error](screenshots/error.png)

### Friendly error message: no internet (status 0)
![no internet](screenshots/no_internet.png)
