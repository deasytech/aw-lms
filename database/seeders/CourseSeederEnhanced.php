<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeederEnhanced extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $instructors = [
      ['name' => 'Marvin McKinney', 'avatar' => 'assets/images/course/course-profile1_3.png'],
      ['name' => 'Darrell Steward', 'avatar' => 'assets/images/course/course-profile1_1.png'],
      ['name' => 'Savannah Nguyen', 'avatar' => 'assets/images/course/course-profile1_2.png'],
      ['name' => 'Devon Lane', 'avatar' => 'assets/images/course/course-profile1_5.png'],
      ['name' => 'Marvin McKinney', 'avatar' => 'assets/images/course/course-profile1_4.png'],
      ['name' => 'Kathryn Murphy', 'avatar' => 'assets/images/course/course-profile1_6.png'],
      ['name' => 'Cody Fisher', 'avatar' => 'assets/images/course/course-profile1_7.png'],
      ['name' => 'Theresa Webb', 'avatar' => 'assets/images/course/course-profile1_8.png'],
      ['name' => 'Floyd Miles', 'avatar' => 'assets/images/course/course-profile1_9.png'],
    ];

    $courses = [
      [
        'title' => 'Adobe Illustrator CC Essentials Online Course',
        'description' => 'Master the fundamentals of Adobe Illustrator CC with this comprehensive online course. Learn vector graphics, logo design, and professional illustration techniques.',
        'category' => 'Graphics',
        'level' => 'Beginner',
        'price' => 0,
        'is_free' => true,
        'duration' => '8 weeks',
        'language' => 'English',
        'rating' => 4.5,
        'students_count' => 199,
        'lessons_count' => 15,
        'thumbnail' => 'assets/images/course/course-thumb1_3.jpg',
        'instructor_avatar' => 'assets/images/course/course-thumb-man1_3.png',
      ],
      [
        'title' => 'Everything You Need for Math Success',
        'description' => 'Comprehensive mathematics course covering algebra, calculus, and statistics. Perfect for students and professionals looking to strengthen their math skills.',
        'category' => 'Science',
        'level' => 'Intermediate',
        'price' => 88500,
        'is_free' => false,
        'duration' => '12 weeks',
        'language' => 'English',
        'rating' => 4.8,
        'students_count' => 169,
        'lessons_count' => 12,
        'thumbnail' => 'assets/images/course/course-thumb1_1.jpg',
        'instructor_avatar' => 'assets/images/course/course-thumb-man1_1.png',
      ],
      [
        'title' => 'British English lessons with real world applications',
        'description' => 'Improve your British English with practical lessons focused on real-world communication. Perfect for business and academic settings.',
        'category' => 'Speaking',
        'level' => 'Intermediate',
        'price' => 73500,
        'is_free' => false,
        'duration' => '10 weeks',
        'language' => 'English',
        'rating' => 4.3,
        'students_count' => 169,
        'lessons_count' => 16,
        'thumbnail' => 'assets/images/course/course-thumb1_2.jpg',
        'instructor_avatar' => 'assets/images/course/course-thumb-man1_2.png',
      ],
      [
        'title' => 'Financial Analyst Training Investing Course',
        'description' => 'Learn financial analysis and investment strategies from industry professionals. Master Excel, financial modeling, and investment principles.',
        'category' => 'Business',
        'level' => 'Expert',
        'price' => 43500,
        'is_free' => false,
        'duration' => '16 weeks',
        'language' => 'English',
        'rating' => 4.6,
        'students_count' => 160,
        'lessons_count' => 10,
        'thumbnail' => 'assets/images/course/course-thumb1_4.jpg',
        'instructor_avatar' => 'assets/images/course/course-thumb-man1_4.png',
      ],
      [
        'title' => 'UI/UX Design Fundamentals for Modern Applications',
        'description' => 'Master the principles of user interface and user experience design. Learn Figma, Adobe XD, and modern design workflows.',
        'category' => 'UI/UX Design',
        'level' => 'Beginner',
        'price' => 118500,
        'is_free' => false,
        'duration' => '14 weeks',
        'language' => 'English',
        'rating' => 4.7,
        'students_count' => 139,
        'lessons_count' => 15,
        'thumbnail' => 'assets/images/course/course-thumb1_6.jpg',
        'instructor_avatar' => 'assets/images/course/course-thumb-man1_6.png',
      ],
      [
        'title' => 'Data Science and Machine Learning with Python',
        'description' => 'Comprehensive data science course covering Python, pandas, machine learning algorithms, and data visualization techniques.',
        'category' => 'Data Science',
        'level' => 'Intermediate',
        'price' => 58500,
        'is_free' => false,
        'duration' => '20 weeks',
        'language' => 'English',
        'rating' => 4.9,
        'students_count' => 179,
        'lessons_count' => 12,
        'thumbnail' => 'assets/images/course/course-thumb1_7.jpg',
        'instructor_avatar' => 'assets/images/course/course-thumb-man1_7.png',
      ],
      [
        'title' => 'Web Development Bootcamp with Modern Technologies',
        'description' => 'Full-stack web development course covering HTML, CSS, JavaScript, React, Node.js, and database management.',
        'category' => 'Development',
        'level' => 'Beginner',
        'price' => 58500,
        'is_free' => false,
        'duration' => '24 weeks',
        'language' => 'English',
        'rating' => 4.4,
        'students_count' => 169,
        'lessons_count' => 15,
        'thumbnail' => 'assets/images/course/course-thumb1_8.jpg',
        'instructor_avatar' => 'assets/images/course/course-thumb-man1_8.png',
      ],
      [
        'title' => 'Digital Marketing Strategy for Modern Businesses',
        'description' => 'Learn digital marketing strategies including SEO, social media marketing, content marketing, and analytics.',
        'category' => 'Marketing',
        'level' => 'Intermediate',
        'price' => 88500,
        'is_free' => false,
        'duration' => '12 weeks',
        'language' => 'English',
        'rating' => 4.2,
        'students_count' => 129,
        'lessons_count' => 12,
        'thumbnail' => 'assets/images/course/course-thumb1_9.jpg',
        'instructor_avatar' => 'assets/images/course/course-thumb-man1_9.png',
      ],
    ];

    $admin = User::where('email', 'admin@example.com')->first() ?? User::first();

    foreach ($courses as $index => $courseData) {
      Course::create([
        'title' => $courseData['title'],
        'slug' => Str::slug($courseData['title']),
        'description' => $courseData['description'],
        'thumbnail' => $courseData['thumbnail'],
        'price' => $courseData['price'],
        'is_free' => $courseData['is_free'],
        'status' => 'published',
        'created_by' => $admin->id,
        'category' => $courseData['category'],
        'level' => $courseData['level'],
        'language' => $courseData['language'],
        'duration' => $courseData['duration'],
        'instructor_name' => $instructors[$index]['name'],
        'instructor_avatar' => $instructors[$index]['avatar'],
        'rating' => $courseData['rating'],
        'students_count' => $courseData['students_count'],
        'lessons_count' => $courseData['lessons_count'],
      ]);
    }
  }
}
