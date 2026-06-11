<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // First, clear existing services to avoid duplicates
    Service::truncate();

    $services = [
      [
        'title' => 'Bespoke Learning',
        'slug' => 'bespoke-learning',
        'description' => 'We provide learning solutions aiming to improve knowledge and skills using a blend of approaches tailored to your organisation and context.',
        'content' => '<p>We provide learning solutions aiming to improve knowledge and skills using a blend of approaches tailored to your organisation and context:</p><ul><li>Interactive training with group work using a number of problem-solving tools.</li><li>Working together on live case studies.</li><li>Demonstrating through role plays.</li><li>Conducting mock interviews.</li><li>Using action learning sets for self-reflective learning.</li></ul>',
        'images' => ['services/learning.jpg', 'services/learning2.jpg', 'services/learning3.jpg'],
        'thumbnail' => 'services/thumbnails/learning-thumb.jpg',
        'status' => true,
        'order' => 1,
        'featured' => true,
        'meta_title' => 'Bespoke Learning Services',
        'meta_description' => 'Customized learning solutions for organizations',
      ],
      [
        'title' => 'Consultancy Services',
        'slug' => 'consultancy-services',
        'description' => 'Our facilitators aim to address planning, strategy development and group problem-solving.',
        'content' => '<p>Our facilitators aim to address planning, strategy development and group problem-solving. They work closely with clients and stakeholders to identify the problem or questions, and then co-plan exercises to help the group derive the insights needed to undercover the issues, challenges, solutions, and next steps.</p>',
        'images' => ['services/consultancy.png', 'services/consultancy2.png'],
        'thumbnail' => 'services/thumbnails/consultancy-thumb.png',
        'status' => true,
        'order' => 2,
        'featured' => true,
        'meta_title' => 'Consultancy Services',
        'meta_description' => 'Professional consultancy services for businesses',
      ],
      [
        'title' => 'Procurement Services',
        'slug' => 'procurement-services',
        'description' => 'We deliver reliable and efficient procurement solutions tailored to organizational needs.',
        'content' => '<p>We deliver reliable and efficient procurement solutions tailored to organizational needs. From strategic sourcing to supply coordination and timely delivery, we ensure quality, compliance, and cost-effective execution for our clients.</p><ul><li>Vendor sourcing</li><li>Product verification</li><li>Supply coordination</li><li>Delivery management</li></ul><p>We are committed to professionalism, transparency, and cost-effective sourcing solutions tailored to client specifications.</p>',
        'images' => ['services/procurement.png', 'services/procurement2.png', 'services/procurement3.png', 'services/procurement4.png'],
        'thumbnail' => 'services/thumbnails/procurement-thumb.png',
        'status' => true,
        'order' => 3,
        'featured' => true,
        'meta_title' => 'Procurement Services',
        'meta_description' => 'Professional procurement and supply services',
      ],
    ];

    foreach ($services as $serviceData) {
      Service::create($serviceData);
    }
  }
}
