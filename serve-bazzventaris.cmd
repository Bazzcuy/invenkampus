@echo off
cd /d "%~dp0"
"C:\Users\bagas\.config\herd\bin\php85\php.exe" -d max_execution_time=0 -S 127.0.0.1:8200 -t public public\index.php >> storage\logs\local-server.log 2>&1
