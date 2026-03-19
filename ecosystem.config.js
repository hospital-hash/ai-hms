
        module.exports = {
            apps: [
              {
                name: 'laravel-app',
                script: 'php',
                args: 'artisan serve --host 0.0.0.0 --port 8080',
                cwd: 'C:/unitederp/software',
                instances: 1,
                autorestart: true,
                watch: false,
                env: {
                  NODE_ENV: 'development'
                },
                env_production: { 
                  NODE_ENV: 'production'
                }
              }
            ]
          };