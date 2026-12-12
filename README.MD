# IPT 2 Week 3 Lab: Mini User Directory from a Public API

**Name:** (sibayan sharimal c) 
**Section:** (3b) 

## Part 3 Test Results

| Test | What I did | What my page showed |
|------|-----------|---------------------|
| Wrong URL | Changed `/users` to `/userz` in users.php | Could not load users (status 404). Please try again later. |
| No internet | Turned off Wi-Fi and reloaded users.php | Could not load users (status 0). The request never reached the server. Check your internet. |
| User with no posts | Opened posts.php?userId=999 | This user has no posts. |
| No userId | Opened posts.php | No user selected. (with link back) |

## Screenshots

### users.php with Company column and links
![users](screenshots/users.png)

### posts.php?userId=1
![posts1](screenshots/posts1.png)

### posts.php?userId=999
![posts999](screenshots/posts999.png)

### newpost.php after successful POST (201)
![newpost](screenshots/newpost.png)

### Friendly error message (Part 3)
![error](screenshots/error.png)