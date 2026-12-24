# SUIT LMS -- Login Credentials

Database: `suit_lms`

## Important login warning

These are the intended usernames/email addresses and passwords
previously assigned in this conversation. **Do not assume every account
can log in yet.**

The earlier SQL used bcrypt hash strings that were not verified against
the listed passwords. In particular, the teacher password hashes were
not confirmed to match the passwords below. The student hashes also need
to be verified before distributing these credentials.

Before using these accounts, reset each account's `users.password` value
using PHP `password_hash($password, PASSWORD_DEFAULT)` and test login
with `password_verify()`.

The existing administrator account and Dr. Umar's account are not listed
because their actual passwords were not provided here.

------------------------------------------------------------------------

## Students

All student accounts use the password pattern `HK@2026` followed by the
three-digit student number.

    No. Student          Email                           Intended password
  ----- ---------------- ------------------------------- -------------------
      1 Hammad           hammad001@suit.edu.pk           `HK@2026001`
      2 Jasim            jasim002@suit.edu.pk            `HK@2026002`
      3 Fazli Wahab      fazli_wahab003@suit.edu.pk      `HK@2026003`
      4 Sardar           sardar004@suit.edu.pk           `HK@2026004`
      5 Mohsin           mohsin005@suit.edu.pk           `HK@2026005`
      6 M. Umar          m_umar006@suit.edu.pk           `HK@2026006`
      7 M. Usman         m_usman007@suit.edu.pk          `HK@2026007`
      8 Mumtaz           mumtaz008@suit.edu.pk           `HK@2026008`
      9 Awais Ali        awais_ali009@suit.edu.pk        `HK@2026009`
     10 Amail            amail010@suit.edu.pk            `HK@2026010`
     11 Abdullah         abdullah011@suit.edu.pk         `HK@2026011`
     12 Afaq Ali         afaq_ali012@suit.edu.pk         `HK@2026012`
     13 Hamayun          hamayun013@suit.edu.pk          `HK@2026013`
     14 Huzaifa          huzaifa014@suit.edu.pk          `HK@2026014`
     15 Umar Farooq      umar_farooq015@suit.edu.pk      `HK@2026015`
     16 M. Adil          m_adil016@suit.edu.pk           `HK@2026016`
     17 Zakariya         zakariya017@suit.edu.pk         `HK@2026017`
     18 Shaheer          shaheer018@suit.edu.pk          `HK@2026018`
     19 Hamid            hamid019@suit.edu.pk            `HK@2026019`
     20 Bilal            bilal020@suit.edu.pk            `HK@2026020`
     21 Sohaib           sohaib021@suit.edu.pk           `HK@2026021`
     22 Zubair           zubair022@suit.edu.pk           `HK@2026022`
     23 Faizan           faizan023@suit.edu.pk           `HK@2026023`
     24 Habib            habib024@suit.edu.pk            `HK@2026024`
     25 Shawal           shawal025@suit.edu.pk           `HK@2026025`
     26 Afaq Ahmad       afaq_ahmad026@suit.edu.pk       `HK@2026026`
     27 Saeed            saeed027@suit.edu.pk            `HK@2026027`
     28 Tanveer          tanveer028@suit.edu.pk          `HK@2026028`
     29 Abdul Muhaimin   abdul_muhaimin029@suit.edu.pk   `HK@2026029`
     30 Shah Faisal      shah_faisal030@suit.edu.pk      `HK@2026030`
     31 Raweeda          raweeda031@suit.edu.pk          `HK@2026031`
     32 Tabassum         tabassum032@suit.edu.pk         `HK@2026032`
     33 Iqra             iqra033@suit.edu.pk             `HK@2026033`
     34 Khansa           khansa034@suit.edu.pk           `HK@2026034`
     35 Asma             asma035@suit.edu.pk             `HK@2026035`

## Teachers

  ---------------------------------------------------------------------------
  Teacher           Email                 Intended password Assigned course
  ----------------- --------------------- ----------------- -----------------
  M. Ismail         ismail@suit.edu.pk    `MI@2026`         CS-313 --
                                                            Computer
                                                            Organization &
                                                            Assembly Language

  Mam Kainat        kainat@suit.edu.pk    `MK@2026`         CS-317 --
                                                            Software
                                                            Requirement
                                                            Specification
                                                            (SRS)

  Mam Arifa         arifa@suit.edu.pk     `MA@2026`         CS-315 --
                                                            Information
                                                            Security

  Tufail Sir        tufail@suit.edu.pk    `TS@2026`         CS-321 --
                                                            E-Commerce

  Dr. Umar          teacher@suit.edu.pk   Not provided      CS-319 -- DevOps
                                                            Tools
  ---------------------------------------------------------------------------

## Accounts not included

-   System Administrator: `admin@suit.edu.pk` --- password not provided.
-   Existing Hammad administrator account: `hamy@suit.com` --- password
    not provided.
-   Dr. Umar: `teacher@suit.edu.pk` --- password not provided.

## Security recommendations

1.  Change these temporary passwords before giving accounts to students
    or teachers.
2.  Generate password hashes in PHP with
    `password_hash($password, PASSWORD_DEFAULT)`.
3.  Verify passwords in PHP with
    `password_verify($password, $storedHash)`.
4.  Do not publish this file in a public repository or expose it on the
    public LMS website.
5.  Delete or securely store this file after credentials have been
    distributed.
