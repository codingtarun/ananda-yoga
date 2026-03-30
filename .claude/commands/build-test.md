# Build Tests

Write comprehensive tests for a feature or component.

## Instructions

Test target: $ARGUMENTS

1. **Feature Tests** (for endpoints):
   - Test all CRUD operations
   - Test authentication/authorization (guest, student, instructor, admin)
   - Test validation (required fields, invalid data, edge cases)
   - Test business logic (booking rules, cancellation windows, waitlist)
   - Test response structure and status codes

2. **Unit Tests** (for services/models):
   - Test service methods with various inputs
   - Test model scopes return correct results
   - Test accessors/mutators compute correctly
   - Test enum values and labels

3. **Standards:**
   - Use Factories for test data (never hardcode)
   - Use `RefreshDatabase` trait
   - Descriptive test method names: `test_student_can_book_class_with_active_membership`
   - Group related tests with `/** @test */` annotation
   - Test both happy path AND failure scenarios
   - Assert specific error messages on validation failures

4. **Run:** `php artisan test --filter=<TestClass>`
