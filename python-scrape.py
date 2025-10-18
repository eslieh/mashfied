import os

def find_large_files(folder_path, size_threshold_mb=10):
    """Scan a folder recursively and list files larger than a given size in MB."""
    large_files = []
    size_threshold_bytes = size_threshold_mb * 1024 * 1024

    for root, _, files in os.walk(folder_path):
        for file in files:
            file_path = os.path.join(root, file)
            try:
                size = os.path.getsize(file_path)
                if size > size_threshold_bytes:
                    large_files.append((file_path, size))
            except (OSError, PermissionError):
                pass  # skip inaccessible files

    return large_files


if __name__ == "__main__":
    folder = input("Enter your project folder path: ").strip()
    size_limit = float(input("Enter size threshold in MB (default 10): ") or 10)

    big_files = find_large_files(folder, size_limit)
    if not big_files:
        print(f"No files larger than {size_limit} MB found.")
    else:
        print(f"\nFiles larger than {size_limit} MB:\n")
        for path, size in sorted(big_files, key=lambda x: -x[1]):
            print(f"{path} - {size / (1024 * 1024):.2f} MB")

