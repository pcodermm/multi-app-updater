# Multi-App Updater Platform

A comprehensive Laravel 12-based platform for managing multiple app updates across different platforms (Android, iOS, Web).

## Features

### 🔐 Authentication
- User login/logout system
- Secure admin panel access

### 📱 App Management (CRUD)
- **Create**: Add new apps with name, icon, version, platform
- **Read**: View all apps in a beautiful grid layout
- **Update**: Click any app card to edit its details
- **Delete**: Remove apps with confirmation

### 🎯 Dashboard Features
- Clean, modern interface with responsive design
- Grid view showing all your apps
- App cards display icon, name, version, platform, and creation date
- Empty state when no apps exist

### ⚙️ Custom Specification Fields
- Add unlimited custom fields for each app (Bundle ID, Target SDK, API keys, etc.)
- Dynamic field management (add/remove fields)
- Support for different data types (text, number, boolean, JSON)
- Sensitive data protection (API keys, passwords)

### 🚀 Update Management
- Version history tracking
- Force update support
- Maintenance mode
- Download link management
- Release notes

### 📱 Multi-Platform Support
- Android apps
- iOS apps
- Web applications

## API Endpoints

### Self-Update Check
```
POST /api/update/self-update
```

**Request Body:**
```json
{
    "package_name": "com.example.app",
    "version_code": 100
}
```

**Response:**
```json
{
    "status": true,
    "title": "Update Available - App Name",
    "message": "A new version is available with bug fixes and new features.",
    "downloadlink": "https://example.com/downloads/app-v2.0.apk",
    "versioncode": 200,
    "force": false,
    "shouldShowInfo": true,
    "maintenanceMode": false
}
```

### App Information
```
GET /api/update/app-info?package_name=com.example.app
```

**Response:**
```json
{
    "status": true,
    "app": {
        "id": 1,
        "name": "App Name",
        "package_name": "com.example.app",
        "icon": "https://example.com/icon.png",
        "platform": "android",
        "current_version": "2.0.0",
        "current_version_code": 200,
        "description": "App description",
        "specifications": [
            {
                "key": "bundle_id",
                "value": "com.example.app",
                "type": "text",
                "description": "Android Bundle ID"
            }
        ]
    }
}
```

## Installation

### Prerequisites
- PHP 8.2+
- Composer
- Laravel 12
- Database (MySQL, PostgreSQL, or SQLite)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd pc_multi_app_updater
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database configuration**
   Update your `.env` file with database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed the database**
   ```bash
   php artisan db:seed
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start the server**
   ```bash
   php artisan serve
   ```

## Usage

### Admin Panel Access
1. Navigate to `/admin/apps`
2. Login with your credentials
3. Start managing your apps

### Adding a New App
1. Click "Add New App" button
2. Fill in app details:
   - **Name**: Display name for the app
   - **Package Name**: Bundle ID (Android) or Bundle Identifier (iOS)
   - **Platform**: Select Android, iOS, or Web
   - **Current Version**: Semantic version (e.g., 1.0.0)
   - **Version Code**: Integer version code (e.g., 100)
   - **Icon URL**: Optional app icon
   - **Description**: Optional app description
   - **Status**: Active/Inactive and Maintenance Mode

### Managing Versions
1. Click on an app card to view details
2. Click "Add New Version" to create a new version
3. Set version details:
   - Version number and code
   - Release notes
   - Download link
   - Force update flag
   - Active status

### Adding Custom Specifications
1. In the app details view, click "Add Specification"
2. Define custom fields:
   - **Key**: Field name (e.g., bundle_id, target_sdk)
   - **Value**: Field value
   - **Type**: Data type (text, number, boolean, JSON)
   - **Description**: Field description
   - **Sensitive**: Mark as sensitive to hide values

## Android Integration

### Update Check Implementation
Your Android app can check for updates using the API:

```kotlin
private fun getSelfUpdate() {
    val responseSelfUpdate = RestAdapter.createAPI(Config.SELF_UPDATE_URL)
        .getSelfUpdate()
    responseSelfUpdate.enqueue(object : retrofit2.Callback<UpdateModel> {
        override fun onResponse(call: Call<UpdateModel>, response: Response<UpdateModel>) {
            if (response.isSuccessful) {
                val responseBody = response.body()
                val status = responseBody?.status
                if (status!!) {
                    val title = responseBody.title
                    val message = responseBody.message
                    val directLink = responseBody.downloadlink
                    val versionCode = responseBody.versioncode
                    val forceUpdate = responseBody.force
                    val shouldShowInfo = responseBody.shouldShowInfo
                    val maintenanceMode = responseBody.maintenanceMode

                    if (shouldShowInfo!!) {
                        // Show update dialog
                        if (maintenanceMode!!) {
                            // Handle maintenance mode
                        } else {
                            // Check if update is needed
                            if (versionCode?.toInt()!! > currentVersion) {
                                // Show update dialog
                            }
                        }
                    }
                }
            }
        }

        override fun onFailure(call: Call<UpdateModel>, error: Throwable) {
            // Handle error
        }
    })
}
```

### API Configuration
Set your API base URL in your Android app:
```kotlin
object Config {
    const val SELF_UPDATE_URL = "https://your-domain.com/api/update/"
}
```

## Sample Data

The platform comes with sample data including:
- Sample Android app with versions and specifications
- Sample iOS app with versions and specifications  
- Sample Web app with versions and specifications

## Security Features

- CSRF protection on all forms
- Input validation and sanitization
- Sensitive data masking
- Authentication required for admin access

## Customization

### Adding New Platform Types
1. Update the platform validation in `AppController`
2. Add platform-specific logic in the `App` model
3. Update the admin views to handle new platforms

### Extending Specifications
1. Add new specification types in the migration
2. Update the `AppSpecification` model
3. Modify the admin interface for new types

## Troubleshooting

### Common Issues

1. **Migration errors**: Ensure your database supports the required features
2. **API not responding**: Check your routes and middleware configuration
3. **Assets not loading**: Run `npm run build` to compile frontend assets

### Debug Mode
Enable debug mode in `.env`:
```env
APP_DEBUG=true
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support and questions, please open an issue in the repository or contact the development team.
