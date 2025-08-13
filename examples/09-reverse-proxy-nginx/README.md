# Example 09: Reverse Proxy with NGINX

This example demonstrates how to set up an NGINX reverse proxy in front of a PHP MCP server.

## Components

- `server.php`: A simple PHP MCP server that listens on `127.0.0.1:8080`.
- `nginx.conf`: An NGINX configuration file that sets up a reverse proxy.

## How to Use

### 1. Run the PHP MCP Server

First, you need to start the PHP server. From the `examples/09-reverse-proxy-nginx` directory, run:

```bash
php server.php
```

The server will start and listen on `http://127.0.0.1:8080`.

### 2. Configure and Run NGINX

Next, you need to configure NGINX to use the provided `nginx.conf` file. The exact steps may vary depending on your operating system and NGINX installation.

A common method on Linux systems is to:

1.  Copy or symlink the `nginx.conf` file to the NGINX `sites-available` directory.
    ```bash
    sudo ln -s "$(pwd)/nginx.conf" /etc/nginx/sites-available/php-mcp-proxy.conf
    ```

2.  Enable the site by creating a symlink in the `sites-enabled` directory.
    ```bash
    sudo ln -s /etc/nginx/sites-available/php-mcp-proxy.conf /etc/nginx/sites-enabled/
    ```

3.  Test the NGINX configuration.
    ```bash
    sudo nginx -t
    ```

4.  If the test is successful, reload NGINX to apply the changes.
    ```bash
    sudo nginx -s reload
    ```

NGINX will now be listening on `http://localhost:8081` and will proxy requests for `/server/mcp` to the PHP server.

### 3. Configure Your MCP Client

Finally, configure your MCP client (e.g., Cursor) to connect to the server through the NGINX proxy.

The URL for the client should be the one exposed by NGINX.

```json
{
    "mcp_servers": {
        "php-nginx-proxy": {
            "url": "http://localhost:8081/server/mcp/sse"
        }
    }
}
```

Now, your MCP client will communicate with the PHP server through the NGINX reverse proxy.
