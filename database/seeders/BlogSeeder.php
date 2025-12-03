<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Clear existing blogs to start fresh
        DB::table('blogs')->delete();

        $posts = [
            [
                'title' => '5 Fun Ways to Practice Multiplication at Home',
                'slug' => 'fun-ways-to-practice-multiplication-at-home',
                'excerpt' => 'Turn multiplication practice from a chore into a game! Discover five creative and engaging activities you can do at home with everyday items to help your child master their times tables.',
                'content' => 'Multiplication is a fundamental skill, but drilling with flashcards can become tedious for kids. The key to mastery is making practice fun and consistent. Here are five simple yet effective ways to turn multiplication practice into an enjoyable family activity.

1. **Multiplication War:** Using a standard deck of cards, remove the face cards. Each player flips two cards and multiplies them together. The player with the highest product wins all the cards. It\'s a fast-paced game of luck and skill!

2. **Roll the Dice:** Grab two dice and have your child roll them. They then multiply the two numbers that land face up. For an extra challenge, use a 12-sided die or add a third die for more complex problems.

3. **Kitchen Math:** Baking is a perfect real-world application of math. Doubling a recipe? Ask your child to calculate the new measurements. Need to divide a batch of cookies evenly? Let them figure out how many each person gets.

4. **Array Hunt:** An array is a perfect visual representation of multiplication. Go on a hunt around the house for arrays, like a muffin tin (4x3), an egg carton (2x6), or even the buttons on a remote control. Have your child write down the multiplication equation for each one you find.

5. **Hopscotch Math:** Draw a hopscotch grid but instead of numbers, write multiplication problems in each square. To advance, your child must correctly solve the problem before hopping on it.

By integrating math into daily play, you help your child build confidence and a positive attitude towards learning.',
                'featured_image' => 'https://placehold.co/1200x630/4F46E5/white?text=Fun+Multiplication',
                'gallery' => [
                    'https://placehold.co/800x600/4F46E5/white?text=Game+of+Cards',
                    'https://placehold.co/800x600/10B981/white?text=Baking+Cookies',
                    'https://placehold.co/800x600/F59E0B/white?text=Hopscotch+Math'
                ],
                'view_count' => 0,
                'read_time' => 5,
                'status' => 'active',
                'created_at' => now()->subMonths(2),
            ],
            [
                'title' => 'The Importance of a Growth Mindset in Math',
                'slug' => 'importance-of-growth-mindset-in-math',
                'excerpt' => "Does your child say, \"I\'m just not good at math\"? This could be a sign of a fixed mindset. Learn how fostering a growth mindset can unlock their potential and transform their relationship with math.",
                'content' => "It's a common phrase heard in many households: \"I'm just not a math person.\" This statement reflects what psychologist Carol Dweck calls a 'fixed mindset'—the belief that our abilities, like intelligence, are static and unchangeable. In the context of math, this can be incredibly limiting.

A 'growth mindset,' on the other hand, is the belief that abilities can be developed through dedication and hard work. This simple shift in thinking can have a profound impact on a child's success in mathematics.

**Why is a Growth Mindset Crucial for Math?**

Math is a subject built on challenges and learning from mistakes. When a child with a fixed mindset encounters a difficult problem, they are more likely to give up, seeing it as proof of their inability. A child with a growth mindset, however, sees that same problem as an opportunity to learn and grow their brain.

**How to Foster a Growth Mindset:**

- **Praise Effort, Not Intelligence:** Instead of saying \"You're so smart,\" say \"I'm so proud of how hard you worked on that problem.\" This reinforces the idea that effort leads to success.
- **Embrace Mistakes:** Normalize mistakes as a natural part of the learning process. When your child gets an answer wrong, say, \"Great! This is a chance for our brains to grow. Let's figure out where we went wrong.\"
- **Use the Power of \"Yet\":** When your child says, \"I can't do this,\" add the word \"yet\" to the end. \"I can't do this... yet.\" This small word implies that with time and effort, they will be able to.

By cultivating a growth mindset, you're not just helping your child with math; you're giving them a valuable tool for facing challenges throughout their life.",
                'featured_image' => 'https://placehold.co/1200x630/10B981/white?text=Growth+Mindset',
                'gallery' => null,
                'view_count' => 0,
                'read_time' => 6,
                'status' => 'active',
                'created_at' => now()->subMonths(1),
            ],
            [
                'title' => 'How to Help Your Child Overcome Math Anxiety',
                'slug' => 'how-to-help-child-overcome-math-anxiety',
                'excerpt' => 'Math anxiety is a real and stressful condition for many students. It can cause panic, avoidance, and a lack of confidence. Here are practical strategies to help your child face math with calm and confidence.',
                'content' => 'Math anxiety is more than just disliking math; it\'s a genuine emotional response that can interfere with a child\'s ability to perform. Symptoms can include a racing heart, sweaty palms, and an overwhelming feeling of fear when faced with a math problem. As a parent, you can play a pivotal role in helping your child manage and overcome this anxiety.

**1. Acknowledge and Validate Their Feelings**
The first step is to listen. Don\'t dismiss their fears by saying, \"Math isn\'t scary.\" Instead, validate their feelings: \"I understand that you feel nervous about math. Let\'s talk about it.\" This shows empathy and builds trust.

**2. Create a Positive and Low-Pressure Environment**
Avoid timed drills and high-stakes tests at home. Focus on the process of learning, not just getting the right answer. Celebrate small victories and effort. Make math a collaborative activity rather than a test.

**3. Break Down Problems**
Large, complex problems can be a major source of anxiety. Teach your child to break them down into smaller, more manageable steps. This makes the problem seem less daunting and provides a clear path to the solution.

**4. Practice Mindfulness and Breathing Techniques**
When anxiety strikes, simple breathing exercises can help calm the nervous system. Practice deep breathing together before starting homework. Inhale slowly for four counts, hold for four, and exhale slowly for six.

**5. Connect Math to the Real World**
Show your child that math isn\'t just an abstract subject in a textbook. Point out how you use it every day—when shopping, cooking, or planning a trip. This makes it more relevant and less intimidating.

Remember, overcoming math anxiety is a process. Be patient, provide consistent support, and celebrate progress, no matter how small.',
                'featured_image' => 'https://placehold.co/1200x630/F59E0B/white?text=Overcoming+Math+Anxiety',
                'gallery' => null,
                'view_count' => 0,
                'read_time' => 7,
                'status' => 'active',
                'created_at' => now()->subWeeks(3),
            ],
            [
                'title' => 'Is Your Child Ready for Division? Key Signs to Look For',
                'slug' => 'is-your-child-ready-for-division',
                'excerpt' => 'Division is a major leap in mathematical thinking. Before they start, ensure your child has a solid foundation. Here are the key signs that indicate your child is ready to tackle division.',
                'content' => 'Division can be a challenging concept for young learners. It\'s often the first time they are asked to work "backwards" from multiplication. Pushing a child into division before they are ready can lead to frustration and confusion. Here are the foundational skills and signs of readiness to look for:

**1. Mastery of Multiplication Facts**
This is the most critical prerequisite. A child should be able to recall multiplication facts quickly and accurately, without relying on counting on their fingers. They should understand that multiplication is repeated addition (e.g., 4 x 3 is 4 + 4 + 4).

**2. Understanding of Subtraction**
Division is essentially repeated subtraction. A child should be comfortable with subtraction facts and understand the concept of "taking away" multiple times.

**3. Grasping the Concept of "Equal Groups"**
Ask your child simple questions like, \"Can you divide these 10 cookies into 2 equal groups?\" If they can physically or mentally distribute items evenly, they are beginning to understand the core idea of division (10 ÷ 2 = 5).

**4. Introduction to Remainders**
A great way to introduce division is with problems that have remainders. For example, \"If you have 7 cookies and want to share them with 2 friends, how many cookies does each person get, and how many are left over?\" This helps them understand that division doesn\'t always result in a whole number.

If your child demonstrates these skills, they are likely ready to begin learning formal division. Start with simple, concrete examples and use visual aids to help them grasp the concept.',
                'featured_image' => 'https://placehold.co/1200x630/EF4444/white?text=Ready+for+Division',
                'gallery' => null,
                'view_count' => 0,
                'read_time' => 4,
                'status' => 'active',
                'created_at' => now()->subWeeks(1),
            ],
            [
                'title' => 'Making Math Fun: Turning Everyday Activities into Learning Opportunities',
                'slug' => 'making-math-fun-everyday-activities',
                'excerpt' => 'Learning math isn\'t confined to the classroom. Discover how you can transform everyday routines and errands into exciting, hands-on math lessons for your child.',
                'content' => 'One of the best ways to reinforce math concepts is by integrating them into your child\'s daily life. This not only makes learning more fun but also shows them the practical value of math in the real world. Here are some ideas for turning everyday activities into fun math lessons.

**At the Grocery Store:**
The grocery store is a math wonderland. Have your child:
- Count items as you put them in the cart.
- Compare prices to find the best deal.
- Estimate the total cost of the items in your cart.
- Weigh produce on the scales and read the numbers.

**On a Walk or Car Ride:**
Turn a simple trip into a counting and pattern-recognition game.
- Count the number of red cars, blue cars, etc.
- Look for patterns in house numbers or license plates.
- Estimate how long it will take to get to your destination.

**In the Kitchen:**
Cooking and baking are filled with opportunities for measurement, fractions, and timing.
- Let them help measure ingredients.
- Ask them to double or halve a recipe.
- Have them keep track of the cooking time on the timer.

**During Playtime:**
Even playtime can be educational.
- Build with blocks and talk about shapes, symmetry, and counting.
- Play board games that involve counting money or rolling dice.
- Sort toys by size, color, or type.

By making math a natural part of your daily conversations, you help your child see it as a useful and interesting tool, not just a school subject.',
                'featured_image' => 'https://placehold.co/1200x630/8B5CF6/white?text=Everyday+Math',
                'gallery' => null,
                'view_count' => 0,
                'read_time' => 5,
                'status' => 'draft', // This is a draft post
                'created_at' => now()->subDays(2),
            ],
        ];

        foreach ($posts as $postData) {
            Blog::create($postData);
        }
    }
}
