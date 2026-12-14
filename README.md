# Team Manager

A small PHP app for managing sports teams and their players and members.

## Pages

| Page | File | What it does |
|------|------|--------------|
| Teams | `index.php` | Lists all teams with their name and date joined. Click a team name to open it. |
| Add Team | `add-team.php` | Form to add a team: team name and date joined. |
| Team details | `team.php?id=…` | Shows a team's details and the players and members who belong to it. |
| Add Player / Member | `add-member.php` | Form to add a player or member: name, player or member, jersey number, team. |

## Validation

- Team name is required and must be unique. Date joined must be a valid date that isn't in the future.
- Players must have a jersey number from 0 to 99. It's optional for members.
- A jersey number can't be used twice on the same team.
- If a form has errors, it shows them next to the fields and keeps what was typed.

## Tech

- Plain PHP 8 with no framework or dependencies.
- PDO with SQLite. The database file `team_manager.sqlite` is created automatically on first load with some sample data.
- All queries use prepared statements, and all output is escaped with `htmlspecialchars`.
- To switch to MySQL, change the DSN in `db.php`.

## Run locally

Requires PHP 8.1+ with the `pdo_sqlite` extension.

```bash
git clone <this repo>
cd team-manager
php -S localhost:8000
```

Then open http://localhost:8000.

## Files

```
index.php       Page 1: teams list
add-team.php    Page 2: add team form
team.php        Page 3: team details and roster
add-member.php  Page 4: add player or member form
db.php          Database connection, schema, sample data, helpers
header.php      Shared header and navigation
footer.php      Shared footer
style.css       Styles
```
