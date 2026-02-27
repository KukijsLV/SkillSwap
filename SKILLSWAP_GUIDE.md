# SkillSwap - Barter-Based Service Exchange Platform

A Laravel 11 application that allows users to exchange skills with others in the community. Share your expertise and learn new skills without spending money.

## Features

- **User Authentication**: Sign up and log in with Laravel Breeze
- **Skill Listings**: Create posts offering your skills and requesting skills you want to learn
- **Advanced Search**: Filter listings by skill name, category, or keywords
- **Messaging System**: Internal chat for users to arrange exchanges
- **User Profiles**: Build your profile with bio and skills information
- **Responsive Design**: Built with Tailwind CSS for a smooth experience on all devices

## Technology Stack

- **Backend**: Laravel 11
- **Authentication**: Laravel Breeze
- **Database**: MySQL/SQLite
- **Frontend**: Blade Templates + Tailwind CSS
- **Build Tool**: Vite

## Installation

### Prerequisites

- PHP 8.2+
- Composer
- Node.js & npm
- MySQL or SQLite

### Setup Steps

1. **Download/Clone the project directory**
   ```bash
   cd c:\laragon\www\SkillSwap
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Create .env file** (if not exists)
   ```bash
   cp .env.example .env
   ```

5. **Generate app key**
   ```bash
   php artisan key:generate
   ```

6. **Set up database** (update `.env` with your database credentials)
   ```bash
   php artisan migrate
   ```

7. **Build frontend assets**
   ```bash
   npm run build
   # or for development with watch mode:
   npm run dev
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

Visit `http://localhost:8000` in your browser.

## Usage

### User Registration
1. Go to the welcome page
2. Click "Sign Up" or "Get Started Free"
3. Fill in your email and password
4. Verify your email (if required)

### Creating a Listing

1. Sign in to your account
2. Click "Browse Listings" → "Post a Listing"
3. Fill in:
   - **Category**: Select a category (Programming, Design, Music, etc.)
   - **Title**: Give your exchange a descriptive title
   - **Description**: Explain what you're offering and what you're looking for
   - **Offered Skill**: What you're offering (e.g., "PHP Programming")
   - **Wanted Skill**: What you want to learn (e.g., "Baking Classes")
4. Click "Post Listing"

### Searching for Skills

1. Browse the listings page
2. Use the search bar to find skills by name or keywords
3. Use the category dropdown to filter by skill type
4. Click "View Details" on any listing to learn more

### Messaging

1. View a listing that interests you
2. Click "Send a message" to contact the listing owner
3. Access all your conversations via "Messages" in the navigation
4. Mark messages as read and delete old messages as needed

### Profile Management

1. Go to "Dashboard" → "Profile"
2. Update your:
   - Name and email
   - Bio (tell others about your skills)
   - Skills (list the skills you have)

## Project Structure

```
app/
├── Models/
│   ├── User.php           # User model with relationships
│   ├── Listing.php        # Skill listing model
│   └── Message.php        # Direct message model
├── Http/Controllers/
│   ├── ListingController.php    # Manage listings
│   └── MessageController.php    # Handle messaging
└── Policies/
    ├── ListingPolicy.php   # Authorization for listings
    └── MessagePolicy.php   # Authorization for messages

database/
├── migrations/
│   ├── ...users_table
│   ├── create_listings_table
│   └── create_messages_table
└── seeders/

resources/
├── views/
│   ├── listings/
│   │   ├── index.blade.php     # Browse all listings
│   │   ├── create.blade.php    # Create new listing
│   │   ├── edit.blade.php      # Edit listing
│   │   └── show.blade.php      # View listing details
│   ├── messages/
│   │   ├── conversations.blade.php  # All conversations
│   │   └── thread.blade.php        # Individual conversation
│   └── layouts/
│       ├── app.blade.php       # Main app layout
│       ├── guest.blade.php     # Guest pages layout
│       └── navigation.blade.php # Navigation bar
```

## Database Schema

### Users Table
- id, name, email, password, email_verified_at
- bio (nullable): User biography
- skills (nullable): User skills description
- timestamps

### Listings Table
- id, user_id, category, title, description
- offered_skill: What the user is offering
- wanted_skill: What the user wants to learn
- status: active, completed, or inactive
- timestamps

### Messages Table
- id, listing_id, sender_id, recipient_id, body
- read_at (nullable): When message was read
- timestamps

## Skill Categories

The platform supports the following categories:
- Programming
- Design
- Writing
- Music
- Cooking
- Languages
- Fitness
- Tutoring
- Handyman Services
- Other

## Search Implementation

Search is implemented using Eloquent's `where` clauses with `like` operators. The search functionality:

- Searches across title, description, offered_skill, and wanted_skill fields
- Supports case-insensitive matching
- Can be filtered by category
- Results are paginated (12 per page)

```php
// Example search query
$listings = Listing::search($searchTerm)->byCategory($category)->paginate(12);
```

## Authorization

The platform uses Laravel's authorization gates and policies:

- Users can only edit/delete their own listings
- Users can only view messages they're involved in
- Listing views are public but message threads are private

## API Routes

Key routes include:

```
GET  /                          # Welcome page
GET  /listings                  # Browse all listings
POST /listings                  # Create new listing
GET  /listings/{listing}        # View listing details
POST /listings/{listing}/edit   # Edit listing form
PATCH /listings/{listing}       # Update listing
DELETE /listings/{listing}      # Delete listing

POST /listings/{listing}/messages  # Send message
GET  /messages/conversations       # View all conversations
GET  /listings/{listing}/messages/{userId}  # View message thread

Auth routes provided by Laravel Breeze
```

## Troubleshooting

### "SQLSTATE[HY000]: General error" during migration
- Ensure your database connection in `.env` is correct
- For SQLite: Make sure the database file is writable

### "php artisan serve" not working
- Make sure you're in the project directory
- Try: `php -S localhost:8000 -t public`

### Assets not loading
- Run `npm run dev` for development mode
- Or `npm run build` for production mode
- Make sure Vite hot module is running

### Cannot send messages
- Make sure you're logged in
- You can't message yourself (can't message on your own listings)
- Both users must exist in the database

## Development Tips

1. **Tinker**: Use `php artisan tinker` to interact with the database
2. **Test Data**: Create test data using seeders or manually
3. **Hot Reload**: Run `npm run dev` for Vite hot reloading
4. **Database**: Check `database/database.sqlite` or your configured database

## Future Enhancements

- Rating and review system
- Skills verification and endorsements
- Scheduling/calendar integration
- Email notifications for new messages
- Advanced search filters (location, rating, etc.)
- Recommended listings based on interests
- Social features (followers, activity feed)

## License

This project is open source and available under the MIT license.

## Support

For issues or questions, please check the Laravel documentation:
- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Breeze](https://laravel.com/docs/breeze)
- [Tailwind CSS](https://tailwindcss.com)
