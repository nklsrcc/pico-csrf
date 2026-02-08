# Minimal CSRF Component (PHP)

A **small, framework-agnostic CSRF protection library** for PHP applications.

Designed to be:
- Header-first (API friendly)
- Secure by default
- Minimal setup
- Explicit (no magic, no middleware traps)
- Composer-ready

This package intentionally avoids framework coupling and over-configuration.

---

## ✨ Features

- Secure token generation using `random_bytes`
- Header-based CSRF tokens (default: `X-CSRF-Token`)
- Session-based storage (pluggable)
- Token expiration (TTL)
- Token rotation after successful validation
- Timing-safe comparisons (`hash_equals`)
- Clear, explicit exceptions
- No HTML helpers, no globals, no auto-wiring

---

## 🚀 Quick Example

```php
use Csrf\CsrfManager;
use Csrf\CsrfConfig;
use Csrf\Storage\SessionStorage;

$csrf = new CsrfManager(
    new SessionStorage(),
    new CsrfConfig(
        header: 'X-CSRF-Token',
        ttl: 900,
        rotateOnSuccess: true
    )
);

// Generate token (send to frontend)
$token = $csrf->generate();

// Validate incoming request
$csrf->validateFromHeaders(getallheaders());
```

---

## 📦 Installation

```bash
composer require your-vendor/minimal-csrf
```

> PHP 8.1+ recommended

---

## 🧠 Design Goals

- Explicit API (no magic middleware)
- Small, auditable codebase (< 1k LOC)
- Secure defaults, configurable when needed
- Works with traditional apps and APIs

---

## 🗂️ Package Structure

```
src/
├── CsrfManager.php
├── CsrfConfig.php
├── Token.php
│
├── Storage/
│   ├── TokenStorageInterface.php
│   ├── SessionStorage.php
│   └── InMemoryStorage.php
│
├── Extractor/
│   ├── TokenExtractorInterface.php
│   ├── HeaderTokenExtractor.php
│   └── BodyTokenExtractor.php (optional)
│
├── Exception/
│   ├── CsrfException.php
│   ├── TokenMissingException.php
│   ├── TokenExpiredException.php
│   └── TokenMismatchException.php
```

---

## 🔐 Token Lifecycle

1. Token is generated using a cryptographically secure RNG
2. Token is stored with an expiration timestamp
3. Client sends token via HTTP header
4. Server validates:
   - Token exists
   - Token not expired
   - Token matches stored value
5. Token is rotated (default behavior)

---

## ⚙️ Configuration

```php
new CsrfConfig(
    header: 'X-CSRF-Token',
    ttl: 900,              // seconds
    rotateOnSuccess: true,
    allowReuse: false
);
```

### Defaults

| Setting | Value |
|------|------|
| Header name | `X-CSRF-Token` |
| Token length | 32 bytes |
| TTL | 15 minutes |
| Rotate on success | Yes |
| Token reuse | No |
| GET requests | Not allowed |

---

## 🧩 Storage

### TokenStorageInterface

```php
interface TokenStorageInterface {
    public function get(): ?Token;
    public function set(Token $token): void;
    public function clear(): void;
}
```

### SessionStorage

- One token per session
- Session must be started externally
- Namespaced session key (`_csrf.token`)

---

## ❗ Exceptions

All exceptions extend `CsrfException`:

- `TokenMissingException`
- `TokenExpiredException`
- `TokenMismatchException`

This allows clean integration with middleware or controllers.

---

## 🧪 Testing Checklist

- Token randomness
- Expiration enforcement
- Header extraction (case-insensitive)
- Rotation invalidates old token
- Timing-safe comparison
- Missing token rejection

---

## 🔒 Security Notes

This library enforces:
- `random_bytes()` for token generation
- `hash_equals()` for comparisons
- Token expiration (TTL)
- Token rotation to prevent replay attacks

It does **not**:
- Auto-start sessions
- Trust GET requests
- Read from superglobals directly

---

## 🛣️ Roadmap

### Phase 1 (Core)
- Header-based CSRF
- Session storage
- Rotation & expiration

### Phase 2 (Optional)
- Double-submit cookie pattern
- PSR-7 request extractors
- Stateless mode
- Middleware adapters

---

## 📜 License

MIT

---

## 🤝 Contributing

PRs welcome, but keep changes:
- Minimal
- Explicit
- Security-focused

If it increases complexity without clear benefit, it probably doesn't belong here.
