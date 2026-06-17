# Xdebug Configuration for PhpStorm

## PHP/Xdebug Side ✓ (Already Configured)

**Configuration file:** `/opt/homebrew/etc/php/8.5/conf.d/99-xdebug.ini`

```ini
zend_extension=xdebug

[xdebug]
xdebug.mode=debug
xdebug.start_with_request=trigger
xdebug.client_host=127.0.0.1
xdebug.client_port=9003
xdebug.idekey=PHPSTORM
xdebug.discover_client_host=0
xdebug.max_nesting_level=256
```

**Key settings:**
- `start_with_request=trigger` - Only debug when explicitly triggered (no more error spam!)
- `idekey=PHPSTORM` - Matches PhpStorm's default IDE key
- `client_port=9003` - Xdebug 3.x default port

## PhpStorm Side (Manual Setup Required)

### Step 1: Configure PHP Interpreter
1. Go to **PhpStorm → Settings → Languages & Frameworks → PHP**
2. Click **...** next to "CLI Interpreter"
3. Add a new interpreter:
   - Name: `Local PHP 8.5`
   - Path to PHP executable: `/opt/homebrew/bin/php`
4. Click **OK**

### Step 2: Configure Debug Port
1. Go to **PhpStorm → Settings → Languages & Frameworks → PHP → Debug**
2. Set **Debug port** to `9003`
3. Click **OK**

### Step 3: Create Debug Configuration
1. Go to **Run → Edit Configurations...**
2. Click **+** → **PHP Web Page**
3. Configure:
   - Name: `Local Debug`
   - Server: Create or select your Symfony server
   - Port: `8000` (or your Symfony server port)
   - IDE key: `PHPSTORM`
4. Click **OK**

### Step 4: Configure Server
1. Go to **PhpStorm → Settings → Languages & Frameworks → PHP → Servers**
2. Click **+** to add a new server
3. Configure:
   - Name: `Symfony Local`
   - Host: `localhost`
   - Port: `8000`
   - Debugger: **Xdebug**
   - Absolute path on server: `/app` (or your container path if using Docker)
4. Click **OK**

### Step 5: Start Listening for Debug Connections
1. Click the **Phone icon** (Start Listening for PHP Debug Connections) in the toolbar
2. Or use keyboard shortcut: `Cmd+F5` (Mac) or `Ctrl+F5` (Windows/Linux)

## How to Trigger Debugging

### Method 1: PhpStorm Toolbar (Recommended)
1. Click the **Phone icon** in PhpStorm toolbar
2. Set breakpoints in your code
3. Navigate to your app in the browser
4. PhpStorm will catch the breakpoints

### Method 2: Browser Extension
1. Install **Xdebug Helper** extension for Chrome/Firefox
2. Set IDE key to `PHPSTORM`
3. Click the extension icon and select **Debug**
4. Navigate to your app

### Method 3: URL Parameter
Add `?XDEBUG_SESSION_START=1` to your URL:
```
http://localhost:8000?XDEBUG_SESSION_START=1
```

### Method 4: Cookie
Set `XDEBUG_TRIGGER=1` cookie in your browser

## Testing the Setup

1. Set a breakpoint in any PHP file
2. Start listening for debug connections in PhpStorm
3. Navigate to your app with debugging triggered
4. PhpStorm should pause at the breakpoint

## Troubleshooting

### Xdebug not connecting
- Check that PhpStorm is listening for connections (phone icon is green)
- Verify IDE key matches (`PHPSTORM`)
- Check port is `9003` in both Xdebug and PhpStorm

### Breakpoints not hit
- Ensure the file path in PhpStorm matches the actual file path
- Check that the server path mapping is correct
- Verify the file is not excluded from debugging

### Performance issues
- `start_with_request=trigger` ensures Xdebug only activates when needed
- Use browser extension for easier triggering
