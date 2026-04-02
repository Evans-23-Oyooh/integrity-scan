import tkinter as tk
from tkinter import ttk, messagebox
import subprocess
import sys

class AdminUserCreator:
    def __init__(self, root):
        self.root = root
        self.root.title("IntegrityScan - Admin User Creator")
        self.root.geometry("500x400")
        self.root.resizable(False, False)
        
        # Set style
        style = ttk.Style()
        style.theme_use('clam')
        
        # Main frame
        main_frame = ttk.Frame(root, padding="20")
        main_frame.pack(fill=tk.BOTH, expand=True)
        
        # Title
        title_label = ttk.Label(main_frame, text="Create Admin User", font=("Roboto", 18, "bold"))
        title_label.pack(pady=(0, 20))
        
        # Name field
        ttk.Label(main_frame, text="Full Name:", font=("Roboto", 10)).pack(anchor=tk.W, pady=(10, 5))
        self.name_entry = ttk.Entry(main_frame, width=40, font=("Roboto", 10))
        self.name_entry.pack(fill=tk.X, pady=(0, 15))
        
        # Email field
        ttk.Label(main_frame, text="Email Address:", font=("Roboto", 10)).pack(anchor=tk.W, pady=(10, 5))
        self.email_entry = ttk.Entry(main_frame, width=40, font=("Roboto", 10))
        self.email_entry.pack(fill=tk.X, pady=(0, 15))
        
        # Password field
        ttk.Label(main_frame, text="Password:", font=("Roboto", 10)).pack(anchor=tk.W, pady=(10, 5))
        self.password_entry = ttk.Entry(main_frame, width=40, font=("Roboto", 10), show="*")
        self.password_entry.pack(fill=tk.X, pady=(0, 15))
        
        # Confirm Password field
        ttk.Label(main_frame, text="Confirm Password:", font=("Roboto", 10)).pack(anchor=tk.W, pady=(10, 5))
        self.confirm_password_entry = ttk.Entry(main_frame, width=40, font=("Roboto", 10), show="*")
        self.confirm_password_entry.pack(fill=tk.X, pady=(0, 20))
        
        # Button frame
        button_frame = ttk.Frame(main_frame)
        button_frame.pack(fill=tk.X, pady=(20, 0))
        
        # Create button
        create_btn = ttk.Button(button_frame, text="Create Admin", command=self.create_admin)
        create_btn.pack(side=tk.LEFT, padx=(0, 10))
        
        # Clear button
        clear_btn = ttk.Button(button_frame, text="Clear", command=self.clear_fields)
        clear_btn.pack(side=tk.LEFT)
        
        # Status label
        self.status_label = ttk.Label(main_frame, text="", font=("Roboto", 9))
        self.status_label.pack(pady=(20, 0))
    
    def validate_inputs(self):
        name = self.name_entry.get().strip()
        email = self.email_entry.get().strip()
        password = self.password_entry.get()
        confirm_password = self.confirm_password_entry.get()
        
        if not name:
            messagebox.showerror("Validation Error", "Please enter a full name.")
            return False
        
        if not email:
            messagebox.showerror("Validation Error", "Please enter an email address.")
            return False
        
        if "@" not in email or "." not in email:
            messagebox.showerror("Validation Error", "Please enter a valid email address.")
            return False
        
        if not password:
            messagebox.showerror("Validation Error", "Please enter a password.")
            return False
        
        if len(password) < 8:
            messagebox.showerror("Validation Error", "Password must be at least 8 characters long.")
            return False
        
        if password != confirm_password:
            messagebox.showerror("Validation Error", "Passwords do not match.")
            return False
        
        return True
    
    def create_admin(self):
        if not self.validate_inputs():
            return
        
        name = self.name_entry.get().strip()
        email = self.email_entry.get().strip()
        password = self.password_entry.get()
        
        try:
            self.status_label.config(text="Creating admin user...", foreground="blue")
            self.root.update()
            
            # Run the artisan command
            result = subprocess.run(
                [sys.executable, "-m", "subprocess", "php", "artisan", "admin:create", name, email, password],
                cwd=".",
                capture_output=True,
                text=True,
                timeout=30
            )
            
            # Alternative: Direct command execution
            import os
            os.system(f'php artisan admin:create "{name}" "{email}" "{password}"')
            
            messagebox.showinfo("Success", f"Admin user '{name}' created successfully!\n\nEmail: {email}")
            self.clear_fields()
            self.status_label.config(text="Admin user created successfully!", foreground="green")
            
        except Exception as e:
            messagebox.showerror("Error", f"Failed to create admin user:\n{str(e)}")
            self.status_label.config(text="Error creating admin user", foreground="red")
    
    def clear_fields(self):
        self.name_entry.delete(0, tk.END)
        self.email_entry.delete(0, tk.END)
        self.password_entry.delete(0, tk.END)
        self.confirm_password_entry.delete(0, tk.END)
        self.status_label.config(text="")

if __name__ == "__main__":
    root = tk.Tk()
    app = AdminUserCreator(root)
    root.mainloop()
