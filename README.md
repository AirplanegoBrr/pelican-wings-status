# Wings Status (by AirplaneGobrr)

Adds public health check endpoints to the Pelican Panel so you can actually monitor your Wings nodes without needing auth tokens or hitting Wings directly.

## Why does this exist?

I opened [pelican-dev/wings#126](https://github.com/pelican-dev/wings/pull/126) to add a `/health` endpoint to Wings. Simple stuff - tools like UptimeRobot just need a `200 OK` to know something is alive, but Wings hands back a `401` on every unauthenticated request, which monitoring tools treat as a failure.

The PR got closed with the excuse that it should be a Panel endpoint instead. So I made it a plugin. ***You're welcome.***

## Installation

1. Install the plugin into your Panel
2. Enable it in the admin panel
3. Configure response fields under plugin settings

## Endpoints

| Method | URL | Description |
|--------|-----|-------------|
| `GET` | `/api/health/wings` | All nodes |
| `GET` | `/api/health/wings/{nodeId}` | Single node by ID |

### Status Codes

| Code | Single node | All nodes |
|------|-------------|-----------|
| `200` | Online | All online |
| `207` | - | Mixed |
| `503` | Unreachable / timed out | All offline |
| `404` | Node not found | - |

### Example Response

```json
{
  "id": 1,
  "name": "US-East",
  "fqdn": "wings.example.com",
  "online": true,
  "response_time_ms": 42,
  "version": "1.11.8",
  "system": {
    "os": "debian",
    "architecture": "x86_64",
    "cpu_threads": 8,
    "kernel_version": "6.1.0-21-amd64"
  }
}
```

## Configuration

All settings live in the admin panel under plugin settings.

| Setting | Default | Description |
|---------|---------|-------------|
| Show Node Name | ✅ | Node's display name |
| Show Node FQDN | ❌ | Node's fully qualified domain name |
| Show Wings Version | ✅ | Wings daemon version |
| Show System Info | ❌ | OS, architecture, CPU threads, kernel version |
| Show Response Time | ✅ | How long Wings took to respond (ms) |

## Features

- No auth needed - fully __**public endpoint**__
- The Panel handles authentication to Wings internally, your monitor never touches Wings directly
- Check all nodes at once or query a specific one by ID
- Toggle what info shows up in the response from the admin settings page
- Proper status codes so UptimeRobot, Uptime Kuma, etc. just work

## Security Notes

- This endpoint is __**public by design**__
- Only non-sensitive node information is exposed
- Be mindful when enabling optional fields on publicly accessible panels

## Development Notes

Built with the help of our beloved Claude <3, I am normally JS/TS dev.
