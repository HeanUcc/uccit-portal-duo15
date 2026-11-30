<?php

// This file contains the automated tests used to check that the main features of the UCC IT Portal are working correctly.

// The tests check that public pages load, course details display correctly, the JSON API returns course information,

// administration pages are protected, contact messages are validated and saved, and staff photos are deleted when staff records are removed.

// Run the tests using the command: php artisan test

// The tests use a separate temporary database so the actual application data will not be affected.

namespace Tests\Feature; // Defines the namespace where the portal's feature tests are stored.

use App\Models\Course;     // here will import the Course model to access and test course records.

use App\Models\Message;  // here will import the Message model to access and test contact messages.

use App\Models\Staff;  // here will import the Staff model to access and test staff records.

use App\Models\User;                         // here will import the User model to create and manage test user accounts.

use Illuminate\Foundation\Testing\RefreshDatabase; // here will import the feature that resets the test database before each test.

use Illuminate\Http\UploadedFile;  // here will import the class used to create fake files for upload testing.

use Illuminate\Support\Facades\Storage; // here will import the storage service so file operations can be tested safely.

use Tests\TestCase;  // here will import Laravel's base testing class.

class PortalTest extends TestCase  // Defines the test class containing the portal's automated feature tests.
{
    use RefreshDatabase; // Refreshes the test database before each test to provide a clean testing environment.

    protected function setUp(): void // Runs automatically before each test method.
    {
        parent::setUp();  // Runs Laravel's default setup process before preparing the test environment.
        Storage::fake('public'); // Uses a temporary storage disk so test uploads and copied images do not affect the actual public storage folder.
    }

    public function test_seeding_builds_a_working_database(): void // here will check if the database seeder creates the required application records.
    {
        $this->seed(); // Runs the DatabaseSeeder to insert sample data into the test database.
      
        $this->assertSame(10, Course::count());                         // here will check if exactly 10 course records were created.
       
        $this->assertGreaterThanOrEqual(5, Staff::count());             // here will check if at least 5 staff records were created.
       
        $this->assertDatabaseHas('users', ['email' => 'duoadmin@itportal.com']); // here will check if the administrator account exists in the users table.
    }

    public function test_public_pages_load(): void // here will check if all the main public pages can be opened successfully.
    {
        $this->seed(); // Adds the required sample records to the test database.
        foreach (['/', '/staff', '/courses', '/admissions', '/social', '/contact', '/login'] as $url) { // Loops through the public page URLs that need to be tested.
            $this->get($url)->assertOk(); // Sends a GET request to each URL and here will check if the page loads successfully with a 200 status.
        }
    }

    public function test_course_details_use_route_model_binding_and_unknown_id_is_404(): void // here will check if course details are displayed correctly using route model binding.
    {
        $this->seed(); // Adds sample courses to the test database.
       
        $course = Course::first(); // Retrieves the first available course from the database.
       
        $this->get('/courses/' . $course->id)->assertOk()->assertSee($course->name); // here will check if the selected course page loads and displays its name.
        
        $this->get('/courses/99999')->assertNotFound(); // here will check if requesting a course ID that does not exist returns a 404 error.
    }

    public function test_api_returns_all_courses_as_json(): void // here will check if the course API returns the correct course information in JSON format.
    {
        $this->seed(); // Adds the sample courses to the test database.
       
        $this->getJson('/api/courses')->assertOk()->assertJsonCount(10)->assertJsonStructure([['id', 'code', 'name', 'credits', 'prerequisites', 'description']]); // here will check if the API responds successfully, returns 10 courses, and includes all required fields.
    }

    public function test_admin_routes_need_login(): void // here will check if visitors must log in before accessing administration pages.
    {       // Loops through the administration URLs that require authentication.
        foreach (['/dashboard', '/admin/courses', '/admin/courses/create', '/admin/staff', '/admin/staff/create', '/admin/messages'] as $url) {
           
            $this->get($url)->assertRedirect('/login'); // here will check if visitors who are not logged in are redirected to the login page.
        }
    }

    public function test_remember_email_cookie_is_saved_and_removed(): void // here will check if the remember-email feature works correctly.
    {
        $this->seed(); // Creates the administrator account needed for the login test.
        $login = ['email' => 'duoadmin@itportal.com', 'password' => 'Duoportal2026!']; // Stores the administrator's login details for testing.
        // here will check if selecting remember email saves the email in a cookie without storing the password.
        $this->post('/login', $login + ['remember_email' => '1'])->assertRedirect('/dashboard')->assertCookie('remember_email', 'duoadmin@itportal.com');
        
        $this->post('/logout'); // Sends a logout request to end the user's session.
       
        $this->post('/login', $login)->assertCookieExpired('remember_email'); // here will check if the remember-email cookie is removed when the option is not selected.
    }
// here will check if an incorrect login displays a general error without revealing which detail was incorrect.
    public function test_wrong_login_shows_a_general_error(): void 
    {
        $this->seed(); // Creates the administrator account for the login test.
        $this->post('/login', ['email' => 'duoadmin@itportal.com', 'password' => 'wrong-password'])->assertSessionHasErrors('email'); // here will check if an incorrect password causes a login error.
        $this->assertGuest(); // Confirms that the user has not been logged in.
    }

    public function test_course_code_is_uppercased_and_description_needs_20_characters(): void // here will check if course codes are saved in uppercase and descriptions meet the minimum length requirement.
    {
        $admin = User::factory()->create(); // Creates a test user account to access the administration section.
       
        $this->actingAs($admin)->post('/admin/courses', ['code' => 'abc123', 'name' => 'Lower Case', 'credits' => 2, 'description' => 'too short'])
            ->assertSessionHasErrors(['description']); // here will check if a description shorter than 20 characters is rejected while the lowercase course code is accepted.
        $this->actingAs($admin)->post('/admin/courses', ['code' => 'abc123', 'name' => 'Lower Case', 'credits' => 2, 'description' => 'A description with more than twenty characters.']); // Submits valid course information to check that the record can be saved.
       
        $this->assertDatabaseHas('courses', ['code' => 'ABC123']); // here will check if the course code was converted to uppercase before being saved.
    }

    public function test_register_route_does_not_exist(): void // here will check if visitors cannot access a public registration page.
    {
        $this->get('/register')->assertNotFound(); // Confirms that the registration route has been removed and returns a 404 error.
    }

    public function test_contact_form_is_validated_and_saved(): void // here will check if the contact form rejects invalid information and saves valid messages.
    {
        $this->post('/contact', ['name' => '', 'email' => 'bad', 'subject' => '', 'message' => 'short'])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']); // here will check if validation errors are returned for all fields containing invalid information.
        $this->assertSame(0, Message::count()); // Confirms that the invalid contact message was not saved to the database.

        $this->post('/contact', ['name' => 'Test Student', 'email' => 'student@example.com', 'subject' => 'Hello', 'message' => 'This message is long enough.'])
            ->assertRedirect('/contact'); // here checks if a valid contact form submission is accepted and redirects back to the contact page.
        $this->assertSame(1, Message::count()); // Confirms that the valid contact message was saved to the database.
    }

// here will check if an administrator can add, edit, and delete courses while following the required validation rules.
    public function test_admin_can_manage_courses_with_assignment_2_rules(): void 
    {
        $admin = User::factory()->create(); // Creates a test user account to perform administration tasks.
       
        $this->actingAs($admin)->post('/admin/courses', ['code' => 'abc12', 'name' => '', 'credits' => 9, 'description' => ''])
            ->assertSessionHasErrors(['code', 'name', 'credits', 'description']); // here will check if invalid course information is rejected and validation errors are returned.
        
        $this->actingAs($admin)->post('/admin/courses', ['code' => 'ABC123', 'name' => 'Test Course', 'credits' => 3, 'description' => 'A test course description that is long enough.'])
            ->assertRedirect('/admin/courses'); // here will check if the valid course information is accepted and the administrator is redirected to the course list.
        $course = Course::where('code', 'ABC123')->firstOrFail(); // Retrieves the newly created course using its course code.
       
        $this->actingAs($admin)->put('/admin/courses/' . $course->id, ['code' => 'ABC123', 'name' => 'Renamed', 'credits' => 4, 'description' => 'A test course description that is long enough.'])
            ->assertRedirect('/admin/courses'); // here will check if the administrator can update the course details successfully.
        $this->assertSame('Renamed', $course->fresh()->name); // here will check if the updated course name was saved correctly in the database.
        
        $this->actingAs($admin)->delete('/admin/courses/' . $course->id)->assertRedirect('/admin/courses'); // here will check if the administrator can delete the selected course.
        
        $this->assertNull(Course::find($course->id)); // Confirms that the deleted course can no longer be found in the database.
    }

    public function test_deleting_staff_also_deletes_the_photo(): void // here will check if deleting a staff record also removes its associated photo.
    {
        $admin = User::factory()->create(); // Creates a test user account to access the staff management section.
       
        $this->actingAs($admin)->post('/admin/staff', [
            'name' => 'Test Staff', 'position' => 'Lecturer', 'phone' => '876-000-0000', 'email' => 'test.staff@example.com',
            
            'photo' => UploadedFile::fake()->image('face.png', 200, 200), // here will create a fake PNG image to test the staff photo upload feature.
        ])->assertRedirect('/admin/staff'); // here will check if the new staff record is saved successfully.
        
        $staff = Staff::where('email', 'test.staff@example.com')->firstOrFail(); // Finds the staff record that was just created.
       
        Storage::disk('public')->assertExists($staff->photo); // here will check if the uploaded photo exists in the public storage disk.
        
        $this->actingAs($admin)->delete('/admin/staff/' . $staff->id)->assertRedirect('/admin/staff'); // Sends a request to delete the selected staff record.
        
        Storage::disk('public')->assertMissing($staff->photo); // Confirms that the staff photo was also removed from storage.
    }

    public function test_messages_are_listed_newest_first(): void // here will check if contact messages are displayed with the most recent message first.
    {
        $admin = User::factory()->create(); // Creates a test user account to access the administration messages page.
        
        // Creates an older contact message by setting its date to one day earlier.
        Message::create(['name' => 'A', 'email' => 'a@example.com', 'subject' => 'OLDEST-SUBJECT', 'message' => 'Message number one here.', ])->forceFill(['created_at' => now()->subDay()])->save();
      
        // Creates a newer contact message using the current date and time.
        Message::create(['name' => 'B', 'email' => 'b@example.com', 'subject' => 'NEWEST-SUBJECT', 'message' => 'Message number two here.']); 
        
        // here will check if the messages page displays the newest message before the older one.
        $this->actingAs($admin)->get('/admin/messages')->assertSeeInOrder(['NEWEST-SUBJECT', 'OLDEST-SUBJECT']); 
    }
}
