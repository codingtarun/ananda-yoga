# Build API

Build a RESTful API endpoint for the Ananda Yoga app.

## Instructions

API to build: $ARGUMENTS

1. **Follow Laravel API conventions:**
   - Resource routes (`Route::apiResource`)
   - JSON Resources for response formatting
   - Form Requests for validation
   - Route model binding with UUID/slug
   - Proper HTTP status codes (200, 201, 204, 404, 422)
   - Consistent JSON response structure

2. **Create:**
   - API route in `routes/api.php` (versioned: `v1/`)
   - Controller with type-hinted methods
   - JSON Resource / Resource Collection
   - Form Request for validation
   - Policy for authorization
   - Feature tests for all endpoints (happy path + edge cases)

3. **Response format:**
   ```json
   {
     "data": {},
     "message": "Success",
     "meta": { "pagination": {} }
   }
   ```

4. **Security:**
   - Sanctum authentication where needed
   - Rate limiting on public endpoints
   - Input validation on all endpoints
   - No mass assignment vulnerabilities

5. **Run tests:** `php artisan test --filter=<TestClass>`
