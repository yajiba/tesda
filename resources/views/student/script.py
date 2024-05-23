# script.py
import sys

def main():
    # Check if arguments are passed
    if len(sys.argv) > 1:
        # Print the argument passed
        print(f"Hello, {sys.argv[1]}!")
    else:
        print("Hello, World!")

if __name__ == "__main__":
    main()
