# Egg Clicker Game - Telegram Mini App

A Laravel-based Telegram mini app where users can click on eggs to break them and earn coins. Premium eggs require watching ads to unlock.

## Features

- 🥚 Multiple egg types with different click requirements
- 💰 Coin reward system
- 📱 Responsive design optimized for mobile
- 🎯 Premium eggs that require ad watching to unlock
- 📊 Progress tracking for each egg
- 🔄 Real-time click updates via AJAX

## Game Mechanics

1. **Basic Eggs**: Start with simple eggs that require fewer clicks
2. **Premium Eggs**: Special eggs that require watching an ad to unlock
3. **Coin Rewards**: Each egg gives coins when broken
4. **Progressive Unlocking**: Complete eggs to unlock new ones
5. **Click Accumulation**: Clicks are stored and sent to backend when egg breaks

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd egg_app
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install Node.js dependencies:
```bash
npm install
```

4. Set up environment:
```bash
cp .env.example .env
php artisan key:generate
```

5. Run migrations and seeders:
```bash
php artisan migrate
php artisan db:seed --class=EggSeeder
php artisan db:seed --class=UserSeeder
```

6. Build assets:
```bash
npm run build
```

7. Start the development server:
```bash
php artisan serve
```

## Usage

1. Register a new account or login with the test account:
   - Email: `test@example.com`
   - Password: `password`

2. Start clicking on eggs to break them and earn coins

3. For premium eggs, click "Watch Ad to Unlock" to unlock them

4. Track your progress and collect coins from broken eggs

## Database Structure

### Tables

- **users**: User accounts with coin balance and Telegram info
- **eggs**: Egg types with click requirements and rewards
- **user_eggs**: User's progress on each egg type
- **egg_clicks**: Click history for analytics

### Models

- `User`: Extended with coin balance and Telegram fields
- `Egg`: Egg types and their properties
- `UserEgg`: User's progress on specific eggs
- `EggClick`: Click tracking

## API Endpoints

- `POST /api/click-egg`: Handle egg clicking
- `GET /api/game-state`: Get user's current game state
- `POST /game/unlock-egg`: Unlock premium eggs

## Telegram Integration

The app is designed to work as a Telegram mini app. Users can:
- Authenticate via Telegram
- Play the game within Telegram's interface
- Watch ads to unlock premium content

## Customization

You can easily customize:
- Egg types and rewards in the `EggSeeder`
- Click requirements and coin rewards
- Visual styling in the Blade templates
- Game mechanics in the controllers

## Technologies Used

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Bootstrap 5, JavaScript, AJAX
- **Database**: SQLite (configurable to MySQL/PostgreSQL)
- **Assets**: Vite, Sass

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).