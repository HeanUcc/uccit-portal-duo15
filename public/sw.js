
// This is the service worker for the UCC IT Portal. It will run in the background

// separately from the webpage. It helps the portal to work offline by saving important

// files in the browser's cache and displaying the offline page when there is no internet connection.

// It is registered using @RegisterServiceWorkerScript in the layout.

const CACHE_NAME = 'ucc-it-portal-v2'; // Sets the name of the cache used to store the portal files. The version number is changed to v2 to replace the previous cache.

const OFFLINE_URL = '/offline.html';// Stores the location of the page that will be displayed when the user is offline.

const PRECACHE = [                     // Lists the files that should be saved in the cache when the service worker is installed.
    '/',                //this saves the portal's home page.
    OFFLINE_URL,   // this saves the offline page for use without an internet connection.
    '/css/portal.css', // Saves the portal's stylesheet to maintain the page's appearance.
    '/logo-192.png',  // Saves the 192-pixel logo used as an application icon.
    '/logo-512.png',    // Saves the 512-pixel logo used as an application icon.
];                                    

self.addEventListener('install', (event) => { // Runs when the service worker is being installed.
    
    event.waitUntil( // Keeps the installation running until the caching process is complete.
        caches.open(CACHE_NAME).then((cache) => // Opens the cache or creates it if it does not already exist.
            Promise.all(PRECACHE.map((url) => cache.add(url).catch(() => null))) // Attempts to save each listed file in the cache without stopping if one file cannot be saved.
        )
    ); 
    self.skipWaiting(); // Allows the new service worker to become active without waiting for existing pages to close.
}); 

self.addEventListener('activate', (event) => { // Runs when the service worker becomes active.
    
    event.waitUntil( // Keeps the activation process running until the cache clean-up is finished.
        caches.keys().then((names) => // Retrieves the names of all caches stored in the browser.
            Promise.all(names.filter((n) => n !== CACHE_NAME).map((n) => caches.delete(n))) // Finds and deletes older caches that are no longer being used.
        ).then(() => self.clients.claim()) // Takes control of the open portal pages once the old caches have been removed.
    ); 
}); 

self.addEventListener('fetch', (event) => { // Runs whenever the webpage requests a resource from the server.
    
    const request = event.request; // Stores the request made by the webpage.
    
    if (request.method !== 'GET') { return; } // Ignores requests that are not GET requests so form submissions and other actions can continue normally.
    
    const url = new URL(request.url); // this creates a URL object to access information about the requested address.
    
    if (url.origin !== self.location.origin) { return; } // Ignores requests sent to websites outside the portal's own domain.

    // Prevents admin, login, and logout pages from being handled or stored by the service worker.
    
    if (url.pathname.startsWith('/admin') || url.pathname.startsWith('/login') || url.pathname.startsWith('/logout')) { return; }

    if (request.mode === 'navigate') { // This checks whether the request is for loading a webpage.
        event.respondWith(    // Allows the service worker to control what is returned to the browser.
            fetch(request) // First attempts to load the requested page from the server to display the latest version.
                .catch(() => caches.match(OFFLINE_URL)) // If the server cannot be reached, displays the saved offline page instead.
        ); 
        
        return; // Stops further processing because the page request has been handled.
    } 

    event.respondWith( // Handles requests for resources such as stylesheets, images, and JavaScript files.
        caches.match(request).then((cached) => // Checks whether the requested file is already available in the browser's cache.
            cached || fetch(request).then((response) => { // Uses the cached file if available; otherwise, attempts to download it from the server.
                if (response.ok) { // Checks that the downloaded file was returned successfully.
                    const copy = response.clone(); // Creates a copy of the response so it can also be stored in the cache.
                    caches.open(CACHE_NAME).then((cache) => cache.put(request, copy)); // Opens the current cache and saves the downloaded file for future use.
                }
                return response; // Sends the downloaded file back to the webpage.
            
            // Returns an empty response with a 504 status if the file is not cached and cannot be downloaded because there is no connection.
            }).catch(() => new Response('', { status: 504, statusText: 'Offline' })) 
        )
    ); 
}); 
