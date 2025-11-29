#!/bin/bash
for i in {1..1000}; do
  curl -s http://10.0.2.15/apache-security-app/ > /dev/null &
done
