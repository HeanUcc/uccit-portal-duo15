{{-- This is the shared form FIELDS used by BOTH the add-course and edit-course pages (code, name, credits, prerequisites, description).
     
Writing them once avoids repeating code. old() keeps what was typed after an error; the 'or saved value' part pre-fills the form when I am editing. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is my admin/courses/form.php, the form shared by the add and edit pages. Same fields, same order and same hints (ITT307 example, credits 1 to 4, prerequisites optional). --}}

{{-- For my A2, in includes/functions.php my validate_course() uppercased the code and required 3 letters + 3 digits. CourseRequest does that now, and this field only shows its error. --}}

<label for="code">Course code (3 uppercase letters + 3 digits, e.g. ITT307)</label> <!-- label for the code input -->
<input id="code" name="code" value="{{ old('code', $course->code ?? '') }}"> <!-- old() = what they typed; else the saved code; else empty (?? '' means "empty if there is no $course", when adding) -->
@error('code') <small class="error">{{ $message }}</small> @enderror {{-- if the code failed validation, show its error under the field --}}

<label for="name">Course name</label> <!-- label for the name input -->
<input id="name" name="name" value="{{ old('name', $course->name ?? '') }}"> <!-- name input,which is pre-filled when editing -->
@error('name') <small class="error">{{ $message }}</small> @enderror {{-- name error --}}

{{-- A2: validate_course() only allowed credits from 1 to 4. CourseRequest keeps that same rule. --}}

<label for="credits">Credits (1 to 4)</label> <!-- label for the credits input -->
<input id="credits" name="credits" type="number" value="{{ old('credits', $course->credits ?? '') }}"> <!-- number input for credits -->
@error('credits') <small class="error">{{ $message }}</small> @enderror {{-- the credits error --}}

<label for="prerequisites">Prerequisites (optional)</label> <!-- label; prerequisites are optional -->
<input id="prerequisites" name="prerequisites" value="{{ old('prerequisites', $course->prerequisites ?? '') }}"> <!-- the prerequisites input -->
@error('prerequisites') <small class="error">{{ $message }}</small> @enderror {{-- prerequisites error --}}

{{--our A2 validate_course() asked for a description of at least 20 characters. CourseRequest keeps that same rule. --}}

<label for="description">Description</label> <!-- the label for the description box -->
<textarea id="description" name="description" rows="5">{{ old('description', $course->description ?? '') }}</textarea> <!-- for a multi-line description box -->
@error('description') <small class="error">{{ $message }}</small> @enderror {{-- description error --}}

<button class="button" type="submit">Save course</button> <!-- submit button -->
<a class="button button-light" href="{{ route('admin.courses.index') }}">Cancel</a> <!-- cancel: go back to the list without saving -->
