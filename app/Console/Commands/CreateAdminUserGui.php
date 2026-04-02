<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class CreateAdminUserGui extends Command
{
    protected $signature   = 'admin:create-gui';
    protected $description = 'Create a new admin user using GUI (Tkinter)';

    public function handle()
    {
        $pythonScript = $this->generatePythonScript();

        // Use bin2hex(random_bytes()) for an unpredictable filename
        $tempFile = sys_get_temp_dir() . '/admin_creator_' . bin2hex(random_bytes(8)) . '.py';

        // Write with 0600 so only the current user can read/execute it
        file_put_contents($tempFile, $pythonScript);
        chmod($tempFile, 0600);

        try {
            $process = new Process(
                ['python', $tempFile],
                base_path()          // set working directory to project root
            );

            // Only enable TTY when actually attached to one
            if (Process::isTtySupported()) {
                $process->setTty(true);
            }

            $process->run();

            if (!$process->isSuccessful()) {
                $this->error('GUI process failed: ' . $process->getErrorOutput());
                return 1;
            }

            return 0;
        } finally {
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
        }
    }

    private function generatePythonScript(): string
    {
        return <<<'PYTHON'
import tkinter as tk
from tkinter import ttk, messagebox
import subprocess
import re

class AdminUserCreator:
    def __init__(self, root):
        self.root = root
        self.root.title("IntegrityScan - Admin User Creator")
        self.root.geometry("500x450")
        self.root.resizable(False, False)

        style = ttk.Style()
        style.theme_use('clam')

        main_frame = ttk.Frame(root, padding="20")
        main_frame.pack(fill=tk.BOTH, expand=True)

        ttk.Label(main_frame, text="Create Admin User", font=("Roboto", 18, "bold")).pack(pady=(0, 20))

        ttk.Label(main_frame, text="Full Name:", font=("Roboto", 10)).pack(anchor=tk.W, pady=(10, 5))
        self.name_entry = ttk.Entry(main_frame, width=40, font=("Roboto", 10))
        self.name_entry.pack(fill=tk.X, pady=(0, 15))
        self.name_entry.focus()

        ttk.Label(main_frame, text="Email Address:", font=("Roboto", 10)).pack(anchor=tk.W, pady=(10, 5))
        self.email_entry = ttk.Entry(main_frame, width=40, font=("Roboto", 10))
        self.email_entry.pack(fill=tk.X, pady=(0, 15))

        ttk.Label(main_frame, text="Password:", font=("Roboto", 10)).pack(anchor=tk.W, pady=(10, 5))
        self.password_entry = ttk.Entry(main_frame, width=40, font=("Roboto", 10), show="*")
        self.password_entry.pack(fill=tk.X, pady=(0, 15))

        ttk.Label(main_frame, text="Confirm Password:", font=("Roboto", 10)).pack(anchor=tk.W, pady=(10, 5))
        self.confirm_password_entry = ttk.Entry(main_frame, width=40, font=("Roboto", 10), show="*")
        self.confirm_password_entry.pack(fill=tk.X, pady=(0, 20))

        button_frame = ttk.Frame(main_frame)
        button_frame.pack(fill=tk.X, pady=(20, 0))

        ttk.Button(button_frame, text="Create Admin", command=self.create_admin).pack(side=tk.LEFT, padx=(0, 10))
        ttk.Button(button_frame, text="Clear",        command=self.clear_fields).pack(side=tk.LEFT, padx=(0, 10))
        ttk.Button(button_frame, text="Exit",         command=self.root.quit).pack(side=tk.LEFT)

        self.status_label = ttk.Label(main_frame, text="", font=("Roboto", 9))
        self.status_label.pack(pady=(20, 0))

    # RFC 5322-inspired simple regex — good enough for a local admin tool
    EMAIL_RE = re.compile(r'^[^@\s]+@[^@\s]+\.[^@\s]+$')

    def validate_inputs(self):
        name     = self.name_entry.get().strip()
        email    = self.email_entry.get().strip()
        password = self.password_entry.get()
        confirm  = self.confirm_password_entry.get()

        if not name:
            messagebox.showerror("Validation Error", "Please enter a full name.")
            return False

        if len(name) > 255:
            messagebox.showerror("Validation Error", "Name must be 255 characters or fewer.")
            return False

        if not email:
            messagebox.showerror("Validation Error", "Please enter an email address.")
            return False

        if not self.EMAIL_RE.match(email) or len(email) > 255:
            messagebox.showerror("Validation Error", "Please enter a valid email address.")
            return False

        if not password:
            messagebox.showerror("Validation Error", "Please enter a password.")
            return False

        if len(password) < 8:
            messagebox.showerror("Validation Error", "Password must be at least 8 characters long.")
            return False

        if password != confirm:
            messagebox.showerror("Validation Error", "Passwords do not match.")
            return False

        return True

    def create_admin(self):
        if not self.validate_inputs():
            return

        name     = self.name_entry.get().strip()
        email    = self.email_entry.get().strip()
        password = self.password_entry.get()

        try:
            self.status_label.config(text="Creating admin user...", foreground="blue")
            self.root.update()

            # Arguments passed as a list — never interpolated into a shell string
            result = subprocess.run(
                ['php', 'artisan', 'admin:create', name, email, password],
                capture_output=True,
                text=True
            )

            if result.returncode == 0:
                messagebox.showinfo("Success", f"Admin user '{name}' created successfully!\n\nEmail: {email}")
                self.clear_fields()
                self.status_label.config(text="Admin user created successfully!", foreground="green")
            else:
                error_msg = result.stderr.strip() or result.stdout.strip() or "Unknown error"
                messagebox.showerror("Error", f"Failed to create admin user:\n{error_msg}")
                self.status_label.config(text="Error creating admin user", foreground="red")

        except Exception as e:
            messagebox.showerror("Error", f"Failed to create admin user:\n{str(e)}")
            self.status_label.config(text="Error creating admin user", foreground="red")

    def clear_fields(self):
        for entry in (self.name_entry, self.email_entry,
                      self.password_entry, self.confirm_password_entry):
            entry.delete(0, tk.END)
        self.status_label.config(text="")
        self.name_entry.focus()

if __name__ == "__main__":
    root = tk.Tk()
    app = AdminUserCreator(root)
    root.mainloop()
PYTHON;
    }
}
