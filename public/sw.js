const CACHE_NAME = 'dopi-sims-v2'; // Updated to force cache refresh
const urlsToCache = [
  // Only cache static assets, NOT pages (pages contain CSRF tokens)
  '/assets/css/style.bundle.css',
  '/assets/css/custom.css',
  '/assets/js/scripts.bundle.js',
  '/assets/js/custom.js',
  '/assets/media/logos/favicon.ico',
  '/assets/plugins/global/plugins.bundle.css',
  '/assets/plugins/global/plugins.bundle.js'
];

// Install event - cache resources
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => {
        console.log('Opened cache');
        // Add resources one by one to handle failures gracefully
        return Promise.allSettled(
          urlsToCache.map(url => 
            cache.add(url).catch(err => {
              console.warn(`Failed to cache ${url}:`, err);
              return null;
            })
          )
        );
      })
      .catch((error) => {
        console.error('Cache install failed:', error);
      })
  );
  self.skipWaiting();
});

// Activate event - clean up old caches
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          if (cacheName !== CACHE_NAME) {
            console.log('Deleting old cache:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    }).then(() => {
      // Clear all caches on activation to ensure fresh start
      return self.clients.claim();
    })
  );
});

// Listen for messages from the page (e.g., logout)
self.addEventListener('message', (event) => {
  if (event.data && event.data.type === 'CLEAR_CACHE') {
    // Clear all caches when user logs out
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          return caches.delete(cacheName);
        })
      );
    }).then(() => {
      event.ports[0].postMessage({ success: true });
    });
  }
});

// Fetch event - serve from cache, fallback to network
self.addEventListener('fetch', (event) => {
  // Skip non-GET requests (POST, PUT, DELETE, etc.)
  if (event.request.method !== 'GET') {
    return;
  }

  // Skip cross-origin requests
  if (!event.request.url.startsWith(self.location.origin)) {
    return;
  }

  const url = new URL(event.request.url);
  
  // NEVER cache authentication-related pages (they need fresh CSRF tokens)
  const authRoutes = [
    '/login',
    '/logout',
    '/register',
    '/forgot-password',
    '/reset-password',
    '/verify-email',
    '/confirm-password'
  ];
  
  const isAuthRoute = authRoutes.some(route => url.pathname === route || url.pathname.startsWith(route + '/'));
  
  // Always fetch from network for auth routes (no caching)
  if (isAuthRoute) {
    event.respondWith(fetch(event.request));
    return;
  }

  // For other routes, try cache first, then network
  event.respondWith(
    caches.match(event.request)
      .then((response) => {
        // Return cached version or fetch from network
        return response || fetch(event.request)
          .then((response) => {
            // Don't cache if not a valid response
            if (!response || response.status !== 200 || response.type !== 'basic') {
              return response;
            }

            // Don't cache HTML pages (they may contain CSRF tokens)
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('text/html')) {
              return response;
            }

            // Clone the response for caching
            const responseToCache = response.clone();

            caches.open(CACHE_NAME)
              .then((cache) => {
                cache.put(event.request, responseToCache);
              });

            return response;
          })
          .catch(() => {
            // Return offline page if available (but not for auth routes)
            if (event.request.destination === 'document' && !isAuthRoute) {
              return caches.match('/');
            }
          });
      })
  );
});

// Handle push notifications (optional)
self.addEventListener('push', (event) => {
  const options = {
    body: event.data ? event.data.text() : 'New update available',
    icon: '/assets/media/logos/favicon.ico',
    badge: '/assets/media/logos/favicon.ico',
    vibrate: [100, 50, 100],
    data: {
      dateOfArrival: Date.now(),
      primaryKey: 1
    }
  };

  event.waitUntil(
    self.registration.showNotification('DOPI SIMS', options)
  );
});

// Handle notification clicks
self.addEventListener('notificationclick', (event) => {
  event.notification.close();
  event.waitUntil(
    clients.openWindow('/')
  );
});

