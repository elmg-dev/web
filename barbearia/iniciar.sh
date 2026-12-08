#!/bin/bash
sudo systemctl start apache2 mysql
xdg-open http://localhost/barbearia >/dev/null 2>&1 &