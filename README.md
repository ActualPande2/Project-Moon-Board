# Project Moon Discussion Board

## Project Overview

**Project Name:** Project Moon Discussion Board  
**Theme:** Online Discussion Board for Project Moon Games

The Project Moon Discussion Board is a Laravel web application where fans of Project Moon can discuss the company's games, share their thoughts, and interact with other community members.

The website has three game communities:

- Lobotomy Corporation
- Library of Ruina
- Limbus Company

Users can create discussion threads, reply to existing discussions, vote on threads and replies, bookmark threads, and browse content from different game communities.

Guests can browse discussions, while registered users can participate in the community.

## ERD

![made in dbdiagram.io](</docs/PMboard ERD.png>)

### Database Relationships

#### One-to-Many Relationships

- **User → Threads:** A user can create multiple threads. Each thread belongs to one user.
- **User → Replies:** A user can create multiple replies. Each reply belongs to one user.
- **Category → Threads:** A game community can contain multiple threads. Each thread belongs to one category.
- **Thread → Replies:** A thread can have multiple replies. Each reply belongs to one thread.
- **Reply → Replies:** A reply can have multiple child replies through the `parent_id` self-reference.

#### Many-to-Many Relationships

**Users ↔ Threads through `thread_bookmarks`**

Users can bookmark multiple threads, and each thread can be bookmarked by multiple users.

Pivot table: `thread_bookmarks`

| Column            | Description                                   |
|-------------------|-----------------------------------------------|
| `user_id`         | References the user who bookmarked the thread |
| `thread_id`       | References the bookmarked thread              |
| `bookmarked_at`   | Records when the bookmark was created         |

The pivot table uses a composite unique key on `(user_id, thread_id)` to prevent duplicate bookmarks.

**Threads ↔ Tags through `thread_tag`**

Threads are associated with tags through the `thread_tag` pivot table.

| Column        | Description               |
|---------------|---------------------------|
| `thread_id`   | References a thread       |
| `tag_id`      | References a tag          |
| `is_primary`  | Indicates the primary tag |

The current design allows one tag per thread.

#### Has-Many-Through Relationship

**Category → Threads → Replies**

A category can access all replies belonging to its threads through the `threads` relationship.

This allows the application to retrieve replies associated with a particular game community without manually querying each thread.

#### Voting Relationships

- Users can vote on multiple threads through `thread_votes`.
- Users can vote on multiple replies through `reply_votes`.
- Each user can have only one vote per thread or reply, with the vote type determining whether it is an upvote or downvote.

## Features

### Guest

- Browse the three game communities.
- View discussion threads.
- Read replies.
- Browse tags.
- View public user information.

### Registered User

- Create discussion threads.
- Select a game community.
- Add a tag to a thread.
- Mark a thread as a spoiler.
- Reply to threads.
- Create nested replies.
- Upvote and downvote threads and replies.
- Bookmark threads.
- View and manage personal bookmarks.
- Edit or delete their own content.

### Content Owner

- Edit their own threads and replies.
- Delete their own threads and replies.
- Manage their own content without modifying other users' posts.

### Moderator

- Access content moderation features.
- Review and moderate threads and replies.
- Remove inappropriate content.

### Administrator

- Access the Admin Dashboard.
- View website statistics.
- Manage registered users and user roles.
- Assign or remove moderator roles.
- Manage tags.
- Manage the three game communities.
- Moderate threads and replies.

## Installation and Setup

### Requirements

- PHP
- Composer
- Node.js and npm
- SQLite

### 1. Clone the Repository

```bash
git clone https://github.com/ActualPande2/Project-Moon-Board.git
cd [YOUR_PROJECT_FOLDER]
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Configure the Environment

Copy the example environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Create an empty SQLite database file at:

`database/database.sqlite`

### 4. Run Migrations and Seeders
<!-- Sir since the deliverables need a migrated and seeded SQLite database at database/database.sqlite.
You do not need to run the command -->

To recreate the database from scratch, run:

```bash
php artisan migrate:fresh --seed
```

This creates the database tables and populates them with the project's demonstration data.

### 5. Run the Application

```bash
composer run dev
```

Open the local URL provided by Laravel.

## Demo Accounts

The following accounts are created through the database seeders.

| Account       | Email                | Password    |
|---------------|----------------------|-------------|
| Administrator | admin@gmail.com      | adminpass123|
| Moderator     | moderator@gmail.com  | modpass123  |
| Regular User  | test@gmail.com       | password123 |

## Screenshots

1. ![Landing page showing the game communities](/docs/Landing%20Page.png)
2. ![Login & Registration Popup](/docs/Login%20and%20Register.png)
3. ![Forum page showing the posts of users](/docs/Forum%20Page.png)
4. ![Thread page that shows the discussions of users in a post](/docs/Thread%20Page.png)
5. ![Where a user can create their own discussion](/docs/Create%20Page.png)
6. ![Profile page that shows users posts,comments, and etc](/docs/User%20Profile.png)
7. ![The Admin page where an admin can manage the communities](/docs/Admin%20Page.png)

## CSS Approach

- The project uses Regular CSS for styling.

## Project Structure

Important Laravel directories used in this project:

- `app/Http/Controllers/` — Handles application requests and coordinates application logic.
- `app/Models/` — Contains Eloquent models and database relationships.
- `app/Http/Requests/` — Contains form validation classes.
- `database/migrations/` — Defines the database structure.
- `database/seeders/` — Populates the database with demonstration data.
- `resources/views/` — Contains Blade templates.
- `routes/web.php` — Defines application routes.
- `public/` — Contains publicly accessible assets.

## Notes

- Guests can browse discussions without registering.
- Authentication is required to participate in discussions.
- Users can only modify their own content, subject to administrator and moderator permissions.
- The application uses SQLite.
- Database tables and demonstration records are created using migrations and seeders.