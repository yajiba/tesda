// PWA Service Worker Registration
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/sw.js')
      .then((registration) => {
        console.log('ServiceWorker registration successful with scope: ', registration.scope);
        
        // Check for updates periodically
        setInterval(() => {
          registration.update();
        }, 60000); // Check every minute

        // Listen for updates
        registration.addEventListener('updatefound', () => {
          const newWorker = registration.installing;
          newWorker.addEventListener('statechange', () => {
            if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
              // New service worker available, show update notification
              if (confirm('A new version is available. Reload to update?')) {
                window.location.reload();
              }
            }
          });
        });
      })
      .catch((error) => {
        console.log('ServiceWorker registration failed: ', error);
      });
  });

  // Listen for controller changes (when a new service worker takes control)
  navigator.serviceWorker.addEventListener('controllerchange', () => {
    window.location.reload();
  });
}

// Handle install prompt
let deferredPrompt;

// Don't prevent default - allow browser's native install icon to appear
window.addEventListener('beforeinstallprompt', (e) => {
  // Store the event for custom install button (optional)
  deferredPrompt = e;
  console.log('PWA install prompt available');
  
  // Optional: You can still show a custom install button if needed
  // showInstallButton();
});

// Function to show install button (optional - you can customize this)
function showInstallButton() {
  // You can create a custom install button here
  // For example, add a button to your UI that calls installPWA()
}

// Function to trigger install prompt
function installPWA() {
  if (deferredPrompt) {
    // Show the install prompt
    deferredPrompt.prompt();
    // Wait for the user to respond to the prompt
    deferredPrompt.userChoice.then((choiceResult) => {
      if (choiceResult.outcome === 'accepted') {
        console.log('User accepted the install prompt');
      } else {
        console.log('User dismissed the install prompt');
      }
      deferredPrompt = null;
    });
  }
}

// Make installPWA available globally
window.installPWA = installPWA;

