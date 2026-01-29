<?php
/**
 * Template Name: Upcoming Movies Schedule
 *
 * Shows upcoming movies schedule for 2025-2027
 * Data sourced from FirstShowing.net
 */

get_header();

// Complete movie schedule data
$schedule = array(
    2025 => array(
        'December' => array(
            array('Dec 19', 'Avatar: Fire and Ash'),
            array('Dec 19', 'The Housemaid'),
            array('Dec 19', 'The SpongeBob Movie: Search for SquarePants'),
            array('Dec 24', 'Father Mother Sister Brother'),
            array('Dec 24', 'The Plague'),
            array('Dec 25', 'Anaconda'),
            array('Dec 25', 'Marty Supreme'),
            array('Dec 25', 'Song Sung Blue'),
            array('Dec 25', 'The Choral'),
            array('Dec 25', 'The Testament of Ann Lee'),
        )
    ),
    2026 => array(
        'January' => array(
            array('Jan 2', 'The Plague'),
            array('Jan 2', 'The Mother and the Bear'),
            array('Jan 2', 'We Bury the Dead'),
            array('Jan 9', 'Greenland 2: Migration'),
            array('Jan 9', 'All That\'s Left of You'),
            array('Jan 9', 'Primate'),
            array('Jan 9', 'Dead Man\'s Wire'),
            array('Jan 9', 'I Was A Stranger'),
            array('Jan 9', 'OBEX'),
            array('Jan 9', 'People We Meet on Vacation'),
            array('Jan 16', '28 Years Later: The Bone Temple'),
            array('Jan 16', 'Charlie the Wonderdog'),
            array('Jan 16', 'Hamnet'),
            array('Jan 16', 'All You Need Is Kill'),
            array('Jan 23', 'Return to Silent Hill'),
            array('Jan 23', 'Mercy'),
            array('Jan 23', 'H is for Hawk'),
            array('Jan 30', 'Arco'),
            array('Jan 30', 'Send Help'),
            array('Jan 30', 'Shelter'),
        ),
        'February' => array(
            array('Feb 6', 'Dracula'),
            array('Feb 6', 'Scarlet'),
            array('Feb 6', 'The Strangers: Chapter 3'),
            array('Feb 13', 'Cold Storage'),
            array('Feb 13', 'GOAT'),
            array('Feb 13', 'Wuthering Heights'),
            array('Feb 20', 'How to Make a Killing'),
            array('Feb 20', 'I Can Only Imagine 2'),
            array('Feb 27', 'Scream 7'),
            array('Feb 27', 'Dreams'),
        ),
        'March' => array(
            array('Mar 6', 'The Bride!'),
            array('Mar 6', 'Pixar\'s Hoppers'),
            array('Mar 6', 'Peaky Blinders: The Immortal Man'),
            array('Mar 13', 'Reminders of Him'),
            array('Mar 20', 'Project Hail Mary'),
            array('Mar 20', 'Billie Eilish - Hit Me Hard and Soft: The Tour'),
            array('Mar 27', 'The Dog Stars'),
            array('Mar 27', 'They Will Kill You'),
        ),
        'April' => array(
            array('Apr 3', 'The Drama'),
            array('Apr 3', 'The Super Mario Galaxy Movie'),
            array('Apr 10', 'Ready or Not 2: Here I Come'),
            array('Apr 17', 'Normal'),
            array('Apr 17', 'The Resurrected'),
            array('Apr 24', 'Michael'),
            array('Apr 24', 'Omaha'),
        ),
        'May' => array(
            array('May 1', 'Animal Farm'),
            array('May 1', 'The Devil Wears Prada 2'),
            array('May 8', 'Mortal Kombat II'),
            array('May 8', 'The Sheep Detectives'),
            array('May 15', 'Is God Is'),
            array('May 15', 'Obsession'),
            array('May 22', 'I Love Boosters'),
            array('May 22', 'The Mandalorian and Grogu'),
            array('May 29', 'Stop! That! Train!'),
        ),
        'June' => array(
            array('Jun 5', 'Animal Friends'),
            array('Jun 5', 'Masters of the Universe'),
            array('Jun 5', 'Power Ballad'),
            array('Jun 12', 'Disclosure Day'),
            array('Jun 12', 'Scary Movie 6'),
            array('Jun 19', 'Girls Like Girls'),
            array('Jun 19', 'Pixar\'s Toy Story 5'),
            array('Jun 26', 'Supergirl'),
        ),
        'July' => array(
            array('Jul 1', 'Minions 3'),
            array('Jul 3', 'Shiver'),
            array('Jul 3', 'Young Washington'),
            array('Jul 10', 'Moana (Live-Action)'),
            array('Jul 17', 'Cut Off'),
            array('Jul 17', 'Christopher Nolan\'s The Odyssey'),
            array('Jul 24', 'Evil Dead Burn'),
            array('Jul 31', 'Spider-Man: Brand New Day'),
        ),
        'August' => array(
            array('Aug 7', 'Once Upon A Time in A Cinema'),
            array('Aug 7', 'Super Troopers 3'),
            array('Aug 14', 'Flowervale Street'),
            array('Aug 14', 'PAW Patrol 3: The Dino Movie'),
            array('Aug 21', 'Mutiny'),
            array('Aug 21', 'Thread: An Insidious Tale'),
            array('Aug 28', 'Cliffhanger'),
            array('Aug 28', 'Coyote vs. Acme'),
        ),
        'September' => array(
            array('Sep 4', 'How to Rob a Bank'),
            array('Sep 11', 'Clayface'),
            array('Sep 11', 'Sense and Sensibility'),
            array('Sep 18', 'Practical Magic 2'),
            array('Sep 18', 'Resident Evil'),
            array('Sep 25', 'Charlie Harper'),
            array('Sep 25', 'Forgotten Island'),
        ),
        'October' => array(
            array('Oct 2', 'Digger'),
            array('Oct 2', 'Verity'),
            array('Oct 9', 'The Legend of Aang: The Last Airbender'),
            array('Oct 9', 'Other Mommy'),
            array('Oct 9', 'The Social Reckoning'),
            array('Oct 16', 'Street Fighter'),
            array('Oct 16', 'Whalefall'),
            array('Oct 23', 'Remain'),
            array('Oct 30', 'Shaun the Sheep: The Beast of Mossy Bottom'),
        ),
        'November' => array(
            array('Nov 6', 'Archangel'),
            array('Nov 6', 'Dr. Seuss\' The Cat in the Hat'),
            array('Nov 13', 'Ebenezer: A Christmas Carol'),
            array('Nov 20', 'The Hunger Games: Sunrise on the Reaping'),
            array('Nov 25', 'Hexed'),
            array('Nov 25', 'Meet the Parents 4: Focker In-Law'),
            array('Nov 26', 'Narnia'),
        ),
        'December' => array(
            array('Dec 4', 'Violent Night 2'),
            array('Dec 11', 'Jumanji 3'),
            array('Dec 18', 'Avengers: Doomsday'),
            array('Dec 18', 'Dune: Part Three'),
            array('Dec 23', 'The Angry Birds Movie 3'),
            array('Dec 25', 'Werwulf'),
        ),
    ),
    2027 => array(
        'January' => array(
            array('Jan 15', 'Children of Blood and Bone'),
        ),
        'February' => array(
            array('Feb 5', 'Ice Age: Boiling Point'),
            array('Feb 12', 'K-Pop Movie'),
            array('Feb 12', 'The Nightingale'),
            array('Feb 19', 'Star Wars: A New Hope (50th Anniversary)'),
            array('Feb 26', 'CoComelon: The Movie'),
        ),
        'March' => array(
            array('Mar 5', 'The Thomas Crown Affair'),
            array('Mar 12', 'Buds'),
            array('Mar 19', 'Sonic the Hedgehog 4'),
            array('Mar 26', 'Godzilla x Kong: Supernova'),
            array('Mar 26', 'The Resurrection of the Christ: Part One'),
        ),
        'April' => array(
            array('Apr 23', 'F.A.S.T. Movie'),
        ),
        'May' => array(
            array('May 6', 'The Resurrection of the Christ: Part Two'),
            array('May 7', 'The Legend of Zelda'),
            array('May 21', 'Bad Fairies'),
            array('May 28', 'Star Wars: Starfighter'),
        ),
        'June' => array(
            array('Jun 11', 'How to Train Your Dragon 2 (Live-Action)'),
            array('Jun 18', 'Pixar\'s Gatto'),
            array('Jun 18', 'Spider-Man: Beyond the Spider-Verse'),
            array('Jun 30', 'Shrek 5'),
        ),
        'July' => array(
            array('Jul 9', 'Man of Tomorrow'),
            array('Jul 23', 'A Minecraft Movie 2'),
            array('Jul 30', 'A Quiet Place Part III'),
        ),
        'August' => array(
            array('Aug 6', 'Bluey: The Movie'),
            array('Aug 6', 'Miami Vice'),
        ),
        'September' => array(
            array('Sep 3', 'The Simpsons Movie 2'),
            array('Sep 17', 'Teenage Mutant Ninja Turtles: Mutant Mayhem 2'),
        ),
        'October' => array(
            array('Oct 1', 'The Batman Part II'),
        ),
        'November' => array(
            array('Nov 5', 'Margie Clause'),
            array('Nov 19', 'The Daniels New Movie'),
            array('Nov 19', 'Gremlins 3'),
            array('Nov 24', 'Frozen III'),
        ),
        'December' => array(
            array('Dec 17', 'Avengers: Secret Wars'),
            array('Dec 17', 'The Lord of the Rings: The Hunt for Gollum'),
        ),
    ),
);

// Count totals
$totals = array();
foreach ($schedule as $year => $months) {
    $totals[$year] = 0;
    foreach ($months as $movies) {
        $totals[$year] += count($movies);
    }
}
$grand_total = array_sum($totals);
?>

<style>
/* Upcoming Schedule - Clean Modern Design */
.tm-schedule {
    max-width: 1200px;
    margin: 0 auto;
    padding: 30px 20px;
}

/* Hero Header */
.tm-schedule-hero {
    text-align: center;
    padding: 50px 30px;
    background: linear-gradient(135deg, rgba(245,197,24,0.2) 0%, rgba(20,20,20,0.95) 50%);
    border-radius: 20px;
    margin-bottom: 40px;
    border: 1px solid rgba(245,197,24,0.3);
}

.tm-schedule-hero h1 {
    font-size: 48px;
    font-weight: 900;
    color: #fff;
    margin: 0 0 15px;
    letter-spacing: -1px;
}

.tm-schedule-hero h1 i {
    color: #f5c518;
    margin-right: 15px;
}

.tm-schedule-hero p {
    font-size: 18px;
    color: rgba(255,255,255,0.7);
    margin: 0 0 30px;
}

/* Stats Row */
.tm-stats-row {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
}

.tm-stat-item {
    background: rgba(0,0,0,0.4);
    padding: 20px 35px;
    border-radius: 15px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.1);
}

.tm-stat-num {
    font-size: 36px;
    font-weight: 800;
    color: #f5c518;
    display: block;
    line-height: 1;
}

.tm-stat-lbl {
    font-size: 13px;
    color: rgba(255,255,255,0.6);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 5px;
}

/* Year Navigation - Sticky */
.tm-year-tabs {
    position: sticky;
    top: 60px;
    z-index: 100;
    display: flex;
    justify-content: center;
    gap: 15px;
    padding: 20px;
    background: rgba(10,10,10,0.98);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    margin-bottom: 50px;
    border: 1px solid rgba(255,255,255,0.1);
}

.tm-year-tab {
    padding: 15px 40px;
    background: transparent;
    border: 2px solid rgba(245,197,24,0.4);
    border-radius: 30px;
    color: #fff;
    font-size: 20px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.tm-year-tab:hover,
.tm-year-tab.active {
    background: linear-gradient(135deg, #f5c518, #d4a500);
    color: #000;
    border-color: #f5c518;
    transform: scale(1.05);
    box-shadow: 0 8px 30px rgba(245,197,24,0.4);
}

/* Year Section */
.tm-year-block {
    margin-bottom: 80px;
}

.tm-year-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 3px solid #f5c518;
}

.tm-year-num {
    font-size: 72px;
    font-weight: 900;
    color: #f5c518;
    line-height: 1;
}

.tm-year-info {
    flex: 1;
}

.tm-year-info span {
    display: block;
    font-size: 16px;
    color: rgba(255,255,255,0.6);
}

/* Month Section */
.tm-month-block {
    margin-bottom: 40px;
}

.tm-month-name {
    font-size: 26px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 20px;
    padding-left: 15px;
    border-left: 4px solid #f5c518;
}

/* Movie List */
.tm-movie-grid {
    display: grid;
    gap: 10px;
}

.tm-movie-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 20px;
    background: rgba(255,255,255,0.03);
    border-radius: 12px;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.tm-movie-item:hover {
    background: rgba(245,197,24,0.1);
    border-color: rgba(245,197,24,0.3);
    transform: translateX(10px);
}

.tm-movie-date {
    flex-shrink: 0;
    width: 70px;
    padding: 8px 12px;
    background: linear-gradient(135deg, rgba(245,197,24,0.2), rgba(245,197,24,0.1));
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #f5c518;
    text-align: center;
}

.tm-movie-name {
    flex: 1;
    font-size: 16px;
    font-weight: 500;
    color: #fff;
}

/* Big Movies Highlight */
.tm-movie-item.highlight {
    background: linear-gradient(135deg, rgba(245,197,24,0.15), rgba(245,197,24,0.05));
    border: 1px solid rgba(245,197,24,0.3);
}

.tm-movie-item.highlight .tm-movie-name {
    font-weight: 700;
    color: #f5c518;
}

/* Mobile Responsive */
@media screen and (max-width: 768px) {
    .tm-schedule {
        padding: 15px 10px;
    }

    .tm-schedule-hero {
        padding: 30px 15px;
    }

    .tm-schedule-hero h1 {
        font-size: 28px;
    }

    .tm-schedule-hero h1 i {
        display: block;
        margin-bottom: 10px;
    }

    .tm-schedule-hero p {
        font-size: 14px;
    }

    .tm-stats-row {
        gap: 10px;
    }

    .tm-stat-item {
        padding: 15px 20px;
        flex: 1;
        min-width: 80px;
    }

    .tm-stat-num {
        font-size: 24px;
    }

    .tm-stat-lbl {
        font-size: 10px;
    }

    .tm-year-tabs {
        gap: 8px;
        padding: 12px;
        top: 50px;
    }

    .tm-year-tab {
        padding: 10px 25px;
        font-size: 16px;
    }

    .tm-year-num {
        font-size: 48px;
    }

    .tm-month-name {
        font-size: 20px;
    }

    .tm-movie-item {
        padding: 12px 15px;
        gap: 12px;
    }

    .tm-movie-date {
        width: 55px;
        font-size: 11px;
        padding: 6px 8px;
    }

    .tm-movie-name {
        font-size: 14px;
    }
}

@media screen and (max-width: 480px) {
    .tm-schedule-hero h1 {
        font-size: 22px;
    }

    .tm-year-tab {
        padding: 8px 18px;
        font-size: 14px;
    }

    .tm-year-num {
        font-size: 36px;
    }

    .tm-year-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .tm-movie-item {
        padding: 10px 12px;
    }

    .tm-movie-date {
        width: 50px;
        font-size: 10px;
    }

    .tm-movie-name {
        font-size: 13px;
    }
}
</style>

<div class="tm-schedule">
    <!-- Hero -->
    <div class="tm-schedule-hero">
        <h1><i class="fas fa-calendar-alt"></i> Movie Release Schedule</h1>
        <p>Complete guide to upcoming theatrical releases for 2025, 2026 & 2027</p>

        <div class="tm-stats-row">
            <div class="tm-stat-item">
                <span class="tm-stat-num"><?php echo number_format($grand_total); ?></span>
                <span class="tm-stat-lbl">Total Movies</span>
            </div>
            <?php foreach ($totals as $year => $count) : ?>
            <div class="tm-stat-item">
                <span class="tm-stat-num"><?php echo $count; ?></span>
                <span class="tm-stat-lbl"><?php echo $year; ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Year Navigation -->
    <div class="tm-year-tabs">
        <?php $first = true; foreach (array_keys($schedule) as $year) : ?>
        <a href="#year-<?php echo $year; ?>" class="tm-year-tab <?php echo $first ? 'active' : ''; ?>" onclick="scrollToYear(<?php echo $year; ?>, this); return false;">
            <?php echo $year; ?>
        </a>
        <?php $first = false; endforeach; ?>
    </div>

    <!-- Years -->
    <?php foreach ($schedule as $year => $months) : ?>
    <section class="tm-year-block" id="year-<?php echo $year; ?>">
        <div class="tm-year-header">
            <span class="tm-year-num"><?php echo $year; ?></span>
            <div class="tm-year-info">
                <span><?php echo $totals[$year]; ?> movies scheduled</span>
            </div>
        </div>

        <?php foreach ($months as $month_name => $movies) : ?>
        <div class="tm-month-block">
            <h3 class="tm-month-name"><?php echo $month_name; ?></h3>
            <div class="tm-movie-grid">
                <?php foreach ($movies as $movie) :
                    // Highlight big movies
                    $big_movies = array('Avengers', 'Spider-Man', 'Star Wars', 'Batman', 'Superman', 'Avatar', 'Dune', 'Frozen', 'Shrek', 'Toy Story', 'Lord of the Rings', 'Hunger Games', 'Mission', 'Minecraft', 'Zelda', 'Sonic', 'Godzilla');
                    $is_highlight = false;
                    foreach ($big_movies as $bm) {
                        if (stripos($movie[1], $bm) !== false) {
                            $is_highlight = true;
                            break;
                        }
                    }
                ?>
                <div class="tm-movie-item <?php echo $is_highlight ? 'highlight' : ''; ?>">
                    <span class="tm-movie-date"><?php echo $movie[0]; ?></span>
                    <span class="tm-movie-name"><?php echo esc_html($movie[1]); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </section>
    <?php endforeach; ?>
</div>

<script>
function scrollToYear(year, btn) {
    document.querySelectorAll('.tm-year-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');

    var el = document.getElementById('year-' + year);
    if (el) {
        var offset = 150;
        var top = el.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top: top, behavior: 'smooth' });
    }
}

// Update active tab on scroll
window.addEventListener('scroll', function() {
    var blocks = document.querySelectorAll('.tm-year-block');
    var tabs = document.querySelectorAll('.tm-year-tab');

    blocks.forEach(function(block, i) {
        var rect = block.getBoundingClientRect();
        if (rect.top <= 200 && rect.bottom >= 200) {
            tabs.forEach(t => t.classList.remove('active'));
            if (tabs[i]) tabs[i].classList.add('active');
        }
    });
});
</script>

<?php get_footer(); ?>

