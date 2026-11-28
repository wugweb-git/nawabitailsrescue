#!/usr/bin/env python3
"""
Sync utility for nawabitailsrescue.org FTP server
Usage:
  python3 scripts/sync_ftp.py --password "YOUR_FTP_PASSWORD" [--download-content] [--download-uploads]
"""

import os
import sys
import ftplib
import argparse
from pathlib import Path

FTP_HOST = "46.28.45.135"
FTP_PORT = 21
FTP_USER = "u544169507.nawabitailsrescue.org"

def get_ftp(password):
    print(f"Connecting to {FTP_HOST}:{FTP_PORT} as {FTP_USER}...")
    try:
        # Try TLS first
        ftp = ftplib.FTP_TLS()
        ftp.connect(FTP_HOST, FTP_PORT, timeout=30)
        ftp.login(FTP_USER, password)
        ftp.prot_p()
        print("Connected securely via FTP_TLS.")
        return ftp
    except Exception as e:
        print(f"FTP_TLS connection failed ({e}), falling back to standard FTP...")
        ftp = ftplib.FTP()
        ftp.connect(FTP_HOST, FTP_PORT, timeout=30)
        ftp.login(FTP_USER, password)
        print("Connected via standard FTP.")
        return ftp

def ensure_remote_dir(ftp, remote_dir):
    parts = remote_dir.strip("/").split("/")
    current = ""
    for part in parts:
        current += f"/{part}"
        try:
            ftp.cwd(current)
        except ftplib.error_perm:
            print(f"Creating remote directory: {current}")
            try:
                ftp.mkd(current)
            except Exception as ex:
                print(f"Could not create {current}: {ex}")

def list_files(ftp, path="."):
    print(f"\nListing contents of '{path}':")
    try:
        ftp.cwd(path)
        items = []
        ftp.retrlines("LIST", items.append)
        for item in items:
            print(f"  {item}")
    except Exception as e:
        print(f"Error listing {path}: {e}")

def download_file(ftp, remote_path, local_path):
    os.makedirs(os.path.dirname(local_path), exist_ok=True)
    with open(local_path, "wb") as f:
        ftp.retrbinary(f"RETR {remote_path}", f.write)

def download_directory(ftp, remote_dir, local_dir):
    os.makedirs(local_dir, exist_ok=True)
    try:
        ftp.cwd(remote_dir)
    except Exception as e:
        print(f"Cannot cd to {remote_dir}: {e}")
        return

    lines = []
    ftp.retrlines("LIST", lines.append)

    for line in lines:
        parts = line.split()
        if not parts:
            continue
        name = parts[-1]
        if name in [".", ".."]:
            continue
        is_dir = line.startswith("d") or parts[0].startswith("d")
        rem_item = f"{remote_dir}/{name}"
        loc_item = os.path.join(local_dir, name)

        if is_dir:
            download_directory(ftp, rem_item, loc_item)
            ftp.cwd(remote_dir)
        else:
            print(f"Downloading: {rem_item} -> {loc_item}")
            download_file(ftp, rem_item, loc_item)

def main():
    parser = argparse.ArgumentParser(description="Hostinger FTP Sync Tool")
    parser.add_argument("--password", required=True, help="FTP account password")
    parser.add_argument("--check", action="store_true", help="Check connection and list public_html")
    parser.add_argument("--ensure-deploy-dir", action="store_true", help="Ensure public_html/ntrdeploy exists")
    parser.add_argument("--download-themes", action="store_true", help="Download wp-content/themes")
    parser.add_argument("--download-uploads", action="store_true", help="Download wp-content/uploads")
    parser.add_argument("--download-content", action="store_true", help="Download entire wp-content (excluding uploads)")

    args = parser.parse_args()

    ftp = get_ftp(args.password)

    try:
        # Check current working directory
        print(f"Remote PWD: {ftp.pwd()}")
        list_files(ftp, ".")

        # List public_html if exists
        try:
            list_files(ftp, "public_html")
        except Exception:
            pass

        if args.ensure_deploy_dir:
            ensure_remote_dir(ftp, "public_html/ntrdeploy")

        if args.download_themes:
            print("\nDownloading wp-content/themes...")
            download_directory(ftp, "public_html/wp-content/themes", "wp-content/themes")

        if args.download_content:
            print("\nDownloading wp-content (themes, plugins, mu-plugins)...")
            download_directory(ftp, "public_html/wp-content/themes", "wp-content/themes")
            download_directory(ftp, "public_html/wp-content/plugins", "wp-content/plugins")

        if args.download_uploads:
            print("\nDownloading wp-content/uploads...")
            download_directory(ftp, "public_html/wp-content/uploads", "wp-content/uploads")

    finally:
        try:
            ftp.quit()
        except Exception:
            pass

if __name__ == "__main__":
    main()
