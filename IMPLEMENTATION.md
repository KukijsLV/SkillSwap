# SkillSwap - Implementation Guide

## System Architecture

SkillSwap is built on Laravel 11 with a clear separation of concerns:

### Core Components

1. **Models** (app/Models/)
   - `User`: Represents platform users with their skills and listings
   - `Listing`: Represents skill exchange offers (what you offer vs. what you want)
   - `Message`: Direct messages between users for negotiating exchanges

2. **Controllers** (app/Http/Controllers/)
   - `ListingController`: Manages CRUD operations for listings
   - `MessageController`: Handles messaging and conversations
   - `ProfileController`: User profile management (from Breeze)
   - `Auth/*`: Authentication handlers (from Breeze)

3. **Policies** (app/Policies/)
   - `ListingPolicy`: Authorization checks for listing operations
   - `MessagePolicy`: Authorization checks for message access
   - Ensures users can only modify their own data

4. **Routes** (routes/web.php)
   - Public routes for browsing listings
   - Protected routes requiring authentication
   - RESTful resource routes for listings and messages

## The Barter Exchange Flow

### Step 1: User Creates a Listing
```

User A says: "I offer PHP Programming, I want Baking Classes"
↓
System creates a Listing with:
├── offered_skill: "PHP Programming" (what User A can give)
├── wanted_skill: "Baking Classes" (what User A wants to learn)
├── title: Descriptive title
├── description: Details about the exchange
└── category: Programming
```

### Step 2: Other Users Browse and Search
```
User B searches for listings
↓
Listing Controller searches using Eloquent where-like:
├── Searches title, description, offered_skill, wanted_skill
├── Optionally filters by category
└── Returns matching listings paginated (12 per page)
```

### Step 3: Users Connect via Messages
```
User B goes to User A's listing and clicks "Send Message"
↓
Message is created with:
├── listing_id: Reference to the listing
├── sender_id: User B's ID
├── recipient_id: User A's ID
└── body: Message content

Both can reply and build a conversation thread
```

### Step 4: Exchange Arrangement
```
Users discuss terms in the message thread
↓
They might agree:
- "I'll teach you PHP over 4 sessions"
- "You teach me baking for 2 sessions"
- "Let's start next week"

(No automatic tracking - users handle coordination)
```

### Step 5: Listing Completion
```
After exchange is done:
↓
User A can update listing status to "completed"
When status = "completed":
├── Listing still visible but marked as done
├── New messages are still possible (for follow-ups)
└── Listing is excluded from active searches
```

## Search & Discovery Mechanism

### Search Functionality Implementation

**Location**: `app/Models/Listing.php`

```php
// Scopes for flexible searching
public function scopeSearch($query, $search)
{
    // Searches across 5 fields for maximum discoverability
    return $query->where(function ($q) use ($search) {
        $q->where('title', 'like', "%{$search}%")
          ->orWhere('description', 'like', "%{$search}%")
          ->orWhere('offered_skill', 'like', "%{$search}%")
          ->orWhere('wanted_skill', 'like', "%{$search}%")
          ->orWhere('category', 'like', "%{$search}%");
    });
}

public function scopeByCategory($query, $category)
{
    return empty($category) ? $query : $query->where('category', $category);
}

public function scopeActive($query)
{
    return $query->where('status', 'active');
}
```

**How Search Works**:
1. User types "PHP" → Finds listings offering or wanting PHP
2. User selects "Programming" → Filters to programming category
3. Checks offered_skill, wanted_skill, title, & description
4. Returns paginated results (12 per page)

### Query Example

```php
// From ListingController::index()
$listings = Listing::query()
    ->active()
    ->search($searchTerm)
    ->byCategory($category)
    ->with('user')
    ->latest()
    ->paginate(12);
```

## Authentication & Authorization

### User Authentication
- Uses **Laravel Breeze** for secure authentication
- Includes login, registration, password reset
- Email verification available
- Session-based authentication

### Authorization (Policies)

**ListingPolicy** ensures:
- Anyone can view listings
- Only authenticated users can create listings
- Only listing owner can edit/delete their listings

```php
public function update(User $user, Listing $listing): bool
{
    return $user->id === $listing->user_id;
}
```

**MessagePolicy** ensures:
- Only sender/recipient can view messages
- Only sender/recipient can delete messages

```php
public function view(User $user, Message $message): bool
{
    return $user->id === $message->sender_id || 
           $user->id === $message->recipient_id;
}
```

## Data Relationships

### User → Listings (One-to-Many)
```php
// User has many listings they posted
User::find(1)->listings; // All listings by this user
```

### Listing → Messages (One-to-Many)
```php
// All messages related to a specific listing
Listing::find(1)->messages; // All discussion on this listing
```

### Message → Sender & Recipient (Belongs-To)
```php
// Each message has a sender and recipient
Message::find(1)->sender;     // User who sent
Message::find(1)->recipient;  // User who received
```

### User → Conversations (Has-Many-Through)
```php
// Get all conversations a user is part of
User::find(1)->receivedMessages()->unread();
```

## Message System Features

### Unread Message Tracking
```php
// Users can see unread message count
Auth::user()->unreadMessageCount(); // Shows in navbar

// Messages have optional read_at timestamp
Message::whereNull('read_at'); // Unread messages
Message::markAsRead(); // Mark individual message as read
```

### Conversation Threading
```php
// Get all messages in a conversation between two users
// Accessed via: /listings/{listing}/messages/{otherUserId}
```

## Profile Management

Users can customize their profile with:
- **Bio**: Personal description and expertise summary
- **Skills**: List of skills they have
- **Email**: Contact information
- **Name**: Display name on the platform

```php
// Profile fields stored in users table
$user->update([
    'bio' => 'PHP developer with 5 years experience',
    'skills' => 'Laravel, PHP, JavaScript, React',
]);
```

## Listing Statuses

Each listing has a status to track its lifecycle:

| Status      | Meaning | Visible in Search |
|-------------|---------|-------------------|
| `active`    | Open for exchanges | Yes |
| `completed` | Exchange done | No |
| `inactive`  | Temporarily hidden | No |

## Categories

Predefined skill categories for easy discovery:
- programming
- design
- writing
- music
- cooking
- languages
- fitness
- tutoring
- handyman
- other

## Frontend Components

### Blade Templating
- Uses Laravel Blade with Tailwind CSS
- Responsive grid layouts (mobile-first)
- Reusable components for consistency

### Layout Hierarchy
```
layouts/app.blade.php (authenticated users)
├── layouts/navigation.blade.php (nav bar with auth links)
├── listings/index.blade.php (grid of all listings)
├── listings/show.blade.php (listing detail + messages)
├── messages/conversations.blade.php (user's chats)
└── messages/thread.blade.php (individual conversation)

layouts/guest.blade.php (unauthenticated users)
└── welcome.blade.php (marketing page)
```

### Key UI Features
1. **Search Bar**: Real-time search for skills/keywords
2. **Category Filter**: Dropdown to filter by category
3. **Listing Cards**: Show offered skill, wanted skill, user info
4. **Message Thread**: Chat interface for direct communication
5. **Pagination**: Navigate through pages of results

## Scalability Considerations

### Current Implementation
- Works well for communities up to ~10,000 active users
- Uses standard SQL queries with indexes

### For Larger Scale
1. **Add elasticsearch** for advanced full-text search
2. **Implement pagination limits** to prevent memory issues
3. **Add message archiving** for performance
4. **Use Redis** for caching popular listings
5. **Implement database replication** for read scaling

## Security Features

1. **CSRF Protection**: Forms use @csrf tokens
2. **Mass Assignment**: Models use $fillable to prevent injection
3. **SQL Injection Prevention**: Uses parameterized queries
4. **Authorization**: Policies check user ownership
5. **Password Hashing**: bcrypt for password security
6. **Email Verification**: Optional email confirmation
7. **Rate Limiting**: Can be added to prevent abuse

## Testing

Sample test data created by seeder:
- 5 test users with realistic data
- 15+ listings across different categories
- Demo user with 3 sample listings showing various use cases

```bash
# Reset and reseed for fresh test data
php artisan migrate:fresh --seed
```

## Performance Optimizations

### Current Optimizations
1. **Eager Loading**: Uses `with('user')` to avoid N+1 queries
2. **Indexing**: Indexes on user_id, status, created_at
3. **Pagination**: Limits results to 12 per page
4. **Caching**: Can leverage Laravel's caching layer

### Future Optimizations
- Add `select()` to limit returned columns
- Implement query result caching
- Use database query analysis tools
- Consider search indexing

## Extending the Platform

### Adding New Features

**Rating System**:
```bash
php artisan make:model Rating -m
php artisan make:model Review -m
```

**User Follows**:
```bash
php artisan make:model Follow -m
```

**Calendar Integration**:
```bash
php artisan make:model Schedule -m
```

## File Upload Support (Future)

To add profile pictures or listing images:
```bash
php artisan make:migration add_avatar_to_users --table=users
php artisan make:migration add_images_to_listings --table=listings
```

## Important Notes

1. **No Payment Processing**: This is a barter platform (non-monetary)
2. **User Responsibility**: Platform doesn't track completion
3. **Community Trust**: Built on user reputation and feedback
4. **Open Platform**: Anyone can create account and post listings
5. **Message Privacy**: Direct messages only between involved users

## Support & Debugging

- Check `storage/logs/laravel.log` for errors
- Use `php artisan tinker` for database inspection
- Enable `APP_DEBUG=true` in `.env` for detailed errors
- Use framework documentation: https://laravel.com/docs

