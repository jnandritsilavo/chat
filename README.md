# Instant Chat for CodeIgniter 3

A real-time chat interface built with CodeIgniter 3 and jQuery that lets users exchange instant messages. The module drops into an existing CodeIgniter application and reuses its user table and sessions.

## Features

- Near real-time messaging with automatic polling (every 2 seconds for messages, every 10 seconds for the conversation list).
- Conversation list with unread message counters.
- User search.
- Modern, messenger-style interface.
- Messages marked as read.
- Responsive design (desktop with a side panel, mobile in full screen).

## Repository contents

```text
chat-system/
  application/
    controllers/Chat.php        Main controller
    models/Chat_model.php       Data model
    views/chat/
      header.php                Header and CSS
      footer.php                Footer
      index.php                 Conversation list
      conversation.php          Single conversation view
  sql/update_database.sql       Database migration script
  docs/                         Detailed installation guide and documentation
  CHANGELOG.md
  INSTALL.txt
```

Additional documents at the root: `AMELIORATIONS.md`, `DOCUMENTATION_COMPLETE.md`, `LIVRAISON_FINALE.md` and `NOUVEAU_MESSAGE.md` (in French).

## Requirements

- PHP 7.4 or later
- MySQL 5.7 or later
- CodeIgniter 3.x
- jQuery 3.6+ and Bootstrap 5.3+

## Installation

1. Run the migration script, which adds the `is_read` column to the messages table, creates the users table if needed and adds the indexes required for performance.

```bash
mysql -u your_user -p your_database < chat-system/sql/update_database.sql
```

2. Copy the application files into your CodeIgniter project.

```bash
cp -r chat-system/application/* /path/to/your/project/application/
```

3. Set the base URL in `application/config/config.php`.

```php
$config['base_url'] = 'http://your-domain.com/';
```

4. Configure the database connection in `application/config/database.php`.

5. Optionally add routes in `application/config/routes.php`.

```php
$route['chat'] = 'chat/index';
$route['chat/conversation/(:any)'] = 'chat/conversation/$1';
```

Then open `http://your-domain.com/chat`.

## Authentication

The module uses CodeIgniter sessions and an existing `system_user` table with these columns:

- `uniqid`: unique user identifier (varchar 25)
- `first_name`: first name
- `name`: last name
- `email_address`: email address
- `profile_photo`: profile picture (nullable)
- `status`: active (1) or inactive (0)

Your login code must store the user's `uniqid` in the session under `user_id`:

```php
$this->session->set_userdata('user_id', $user_uniqid);
```

## Endpoints

| Method | URL | Purpose |
|---|---|---|
| GET | `/chat` | Conversation list |
| GET | `/chat/conversation/{contact_id}` | Conversation with a contact |
| POST | `/chat/send_message` | Send a message (AJAX) |
| POST | `/chat/get_new_messages` | Fetch new messages (AJAX) |
| POST | `/chat/get_unread_count` | Unread message counter (AJAX) |
| POST | `/chat/search_users` | Search users (AJAX) |

## Customization

Colors are CSS variables defined in `header.php`:

```css
:root {
    --primary-color: #0084ff;
    --secondary-color: #f0f2f5;
    --text-color: #050505;
    --border-color: #e4e6eb;
    --hover-color: #f2f3f5;
}
```

The polling interval is set in `conversation.php`:

```javascript
// Currently 2 seconds; use 5000 for 5 seconds
setInterval(pollNewMessages, 2000);
```

## Technical notes

- Query optimization: indexes on frequently searched columns, a default limit of 50 loaded messages and cached user information.
- Security: CodeIgniter CSRF protection, HTML escaping of messages, input validation and prepared statements against SQL injection.

## Troubleshooting

- Messages do not appear: check that jQuery is loaded, look for errors in the browser console and verify that `base_url` is correct.
- 404 on routes: check the CodeIgniter `.htaccess` file and that `mod_rewrite` is enabled.
- Styles are not applied: check that Bootstrap and Font Awesome are loaded.

## Possible improvements

- [ ] WebSocket instead of polling
- [ ] Push notifications
- [ ] File and image sharing
- [ ] Reactions
- [ ] Real-time online status
- [ ] Voice messages
- [ ] Group conversations
- [ ] Message encryption
- [ ] Infinite scroll history

## License

Released under the MIT License. See [LICENSE](LICENSE).

## Support

Open an issue for any question or problem.
