<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StoreController extends Controller
{
    private $products = [
        // Skincare (Original)
        [
            'id' => 1,
            'name' => 'Hydrating Glow Serum',
            'category' => 'Skincare',
            'price' => 35.00,
            'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&q=80&w=800',
            'description' => 'A lightweight serum that deeply hydrates and plumps the skin, leaving a radiant, youthful glow. Infused with hyaluronic acid and essential vitamins.'
        ],
        [
            'id' => 2,
            'name' => 'Rosewater Toner',
            'category' => 'Skincare',
            'price' => 22.00,
            'image' => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSDkUXUHwGF1Hb0O79MGGy0TxkwIOYOjPq-Lg&s",
            'description' => 'Soothe and refresh your skin with our all-natural rosewater toner. Perfect for balancing pH levels and preparing your face for moisturisers.'
        ],
        [
            'id' => 3,
            'name' => 'Vitamin C Day Cream',
            'category' => 'Skincare',
            'price' => 45.00,
            'image' => "https://img-1.kwcdn.com/product/fancy/68f81ba2-d95b-4b92-8cb5-0b17315bac52.jpg?imageView2/2/w/1300/q/80/format/avif",
            'description' => 'Brighten your complexion with our Vitamin C Day Cream. Formulated to protect against environmental stressors while keeping skin moisturised.'
        ],
        [
            'id' => 4,
            'name' => 'Purifying Clay Mask',
            'category' => 'Skincare',
            'price' => 28.00,
            'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&q=80&w=800',
            'description' => 'Deeply cleanse your pores with our mineral-rich clay mask. Helps absorb excess oil and remove impurities for a clearer complexion.'
        ],
        // Body Care (Original)
        [
            'id' => 5,
            'name' => 'Whipped Shea Body Butter',
            'category' => 'Body Care',
            'price' => 32.00,
            'image' => 'https://images.unsplash.com/photo-1617897903246-719242758050?auto=format&fit=crop&q=80&w=800',
            'description' => 'Luxuriously rich body butter infused with pure shea extract. Melts into the skin for 24-hour hydration and softness.'
        ],
        [
            'id' => 6,
            'name' => 'Exfoliating Sea Salt Scrub',
            'category' => 'Body Care',
            'price' => 25.00,
            'image' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&q=80&w=800',
            'description' => 'Revitalize dull skin with our Mediterranean sea salt scrub. Buffs away dead cells while essential oils leave a silky smooth finish.'
        ],
        [
            'id' => 7,
            'name' => 'Nourishing Body Oil',
            'category' => 'Body Care',
            'price' => 40.00,
            'image' => 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxAQEA8OEBAPDw8QEBANDw8NDxAQDw8PFRUWFhURFRUYHSggGBolGxUVITEhJSkrLi4uFx8zODMtNygtLisBCgoKDg0OGxAQFS0mHR0rLS0tKy0tLS0tLS0tLS0tLS0tLSsrLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLf/AABEIAOEA4QMBIgACEQEDEQH/xAAcAAABBQEBAQAAAAAAAAAAAAAAAQIDBAUGBwj/xABIEAACAQIDBAcFAwgHCAMAAAAAAQIDEQQSIQUxQVEGE2FxgZGxFCIyM6HB0fAHFSNCUnJzghYkU2KSsuElRHSDk6LC0jQ1Q//EABoBAQADAQEBAAAAAAAAAAAAAAABAgMEBQb/xAAnEQEAAgICAQMDBQEAAAAAAAAAAQIDEQQxEiEyUSJBYRNScYGRBf/aAAwDAQACEQMRAD8A9bEFAsqBBQAQAAAAAABBQAQAAAAHpv0vuvxGVKsY/FKMf3ml6gOAh9tpf2tP/qR+8csTTe6cH3TiwJBATT3O/cAAIKIAjGscxrCDWZe3cPmg2arIMTDNFoTG4TDnNnz91dhs4aZh01knKJo4SoUqtLUZi9IcLCVN3SuzZTujK29K0F3lr9IhyH5lj+wgNu7Aw8Km5d2AAdCAAAAgCiAAAAAAAAjJsVpSdtPdlu/dZCyXGfKf7s/8rCJcv0unJ4bBO7b9upavV7mR/lj/APrt/wCvD0YnS+SWDwrva2NpP6DPy0S/2b/zKf2i3RXt4TVgs+E/ivTgtYanUfkxiv03/EQOWm/0mFX9+P1yHU/kyfzv48GZtJeh9HZf1mOrtltv5No7Q4fow/6zHuf+ZncFqdKAQUCwaxGOY1hBrGtD2NYHNbYpZail2i0J6rtNDbVDNBsw6NXRc0zOfSV3SYeV0ZW3ZawXaXMBUKO2takEXn1hVF1a5Ck2UBodWKIBIUQAAAAAEAUQAAAARkmO+TL9yf8AlZHJ/hlLae2YQptNRldOKUZ3crq1kkt46QwemUHLBYVa39tpP6Mi/Lbf827v16X2lbbW2etpUaGWrRcK0a+ecG72VsmVapmZ076QvaOHeGUXRjeElKTU9VfhZb78+BnbLX5TWsvJJ363C99Pz9w638mS+d/Gj6My57Ak5Updel1eV/AtWra79N3ab/Q/Bey5454zz1IybleCjZW4X5lIyV+Wkw7How/6zDtcl9ZHenH9HtktVIVuuoSSea1OeZu99N3adgaY+mZAFELhGNY5iMBrGscxAhmbWxShCV+R5/8A0gpxqTjdc0df0uw7dKVnbRnge1YVI1ZJN3uyJrtMS9awHS2lGyclp2lbbHTGl1sfeXmeMVnUvq35sqTlLi2+9kJe7/0wo/tIDwfO+b8wJ2al9lgAEoAAAAAAAAAAIAABT2rK1KTsnu0e7ec5+cFOXs66rMrt08s73Vr8LcV5nR7W+VLvj6nAYKp/tWXaqy9PuOXkTbU6nWoWq3MZTxLUF1NKVr2ySiorV2vdrgU9qYPGStlw1CSsviqL7zpXuj+OI+s9fI82eRkjf1NYiPhx9PZeIcXnwlHN+rllC3i84tDZGItrgqCf8Rf+x1iJ6RjGfJ+5bUfDmqGy8TeL9npQUZJtxkrpJrd7x2REvhl3Ep6vCtaYnc7Y3Agoh2qEEYogQaIxzK+KrqCbYGN0prqNKXceV7JwNKtXrSms1tyeiN3p50hVnCL1PNobWqwk5Qk4t7+TLRMR2TG2v0swNKnrBJa2stxxddK5o4zF1KrvOTfoUJxK2nfSYQZRSTKBCX2KAASgAAAAAAAACAAAAFPavypd8fU8wp11HaMKjaSdSorvdaUrHp+1V+il3r1PIsXUy4mm966xtp66ZtzMMsbif4Wh6d7RFyVNNuSV2lGVkryWrtZaxl5DcTjqcczcnaMo021CclnbjFRTS1eaSVlzIcNs6NOanGTfu5PftJqOacklLevja7kiDamy1Um52nJvI/d6pKWWpCpFTTXv2dNJX3KUubZ4ltNoXHj6SUm5xjklThPNeLjKpl6uLT1TeeKXeSLaVGPxTyr9qUZqDtJRdpNWdm+D7dyM97IhO85Z4zlFwbi4q/upRlZK14625ZpF3D7NgsqzTlCEs1OEsjjT1vZaXatdat6NlI0loQxMHngn70VJNWa3b/VeZbM7D4CFOEsubTNJXle2jVu63PkjSPW4PUsbkAAO9QgjFGVJWVwIsRVUVdnBdLukigpRT1L/AEs26qcWk9TyDbePlVk27gUdrY+VWTbdzOuEhrQSJMrSlqWJFWUdSA64DbCAfYoABKAAAAAAAAAAAAABT2q/0Uu9ep5Jj9n1HPMovRy9T1ra/wAqXfH1Q3D7LpuDbim20/ozl5GTw/uFojarTd4wfYiSpvFqRs7cm0EzxbN4NJaRES0jOEp5/BP91lkhpq6aJj2eB7ZYZAIKId6hGZO28S4wdk3pwNiKuPlgoyWquEPCNtqvXrKOSdnK18rtYsYvo/eGWNOTdrJZXds9oexKN75FfuJ8PsumpKWVadhesxCsxL5f2r0bxdH3p0KkYc8rasZHVS3NNeDPsLE4KnOLjKMWmrNNI5LFdCsI5N9VDyRX0T9UPmWSYx0pPdGT8GfSr6F4VbqUfJDo9FMMv/zj5IjSdy+aPZan7E/8LA+mP6NUP7OPkgGj1dIAASkAAEBRAABQEAAFEACptb5Uu+Pqi3hfgXgU9r/Kl3x9UWsI/cXcjg5n2aUUcV8b7ypjsbClbPm1V1aLf60Y+s0WNoN3nl+Kzy3V1mtppx1MrFzrScn1SzRtlTjmjJLVtS/ejFpcdP5fLlqnq7RhFzjabcKfWtJJ3ja9lrvLKxSTtlk3aDa91Wc21FO75pmJUo1M/u0I9U5ZVenG/VWe9NX47nvvZZbFnDxxDSzUoylZL3404xSVpZd17b42568fdpqEtnZ2OjVvljJLWzlpdp7jRM3AU6i1nb4dcqik5ae9pzsaR6/A9ssLgAA71ElFFuKK1BFlAKwixGxEwHTmU6jZNVZVb7AI6j7SvN9pLVl2FSpUYD8wFfrH2CgaoABIUBAISUAAAAACAAABT2t8qXfH1RZwr9xdyK21vlS74+qLGF+Fdxwc1pRk42hUzu1S3C7inwWtvMiqUKzv+ls9LJRVlp9dbPwsX8X8b8PREczyrS1hVqUqjUcs8rSabazX3a8Nfx3Jh8HNL5suHDstz13Fkkp7ilUpcLRcVrJy0trfXtLxWpPRlk9jge2WGQgAId6ixRLBBRJwEbG5h0iKQDarK7sS1LkLuBBXS7SlO3aXa5SqICKyALdqAgbIogEhQAAAUQAkoCAEAAEAq7V+VLvj6osYb4V3FfanypeHqT4b4V3HBzWlFPF/G/D0I5okxnxvw9CtiMRGFszte9tHrZXZ5Nm0FyLkSQgrbl5FKOPpttXd1T67c9afCa5piU9rUnG6z2eqeW99E9Lb9GnpfeitYG3SSylgzsFjI1E0rqyu1LR67vQ0D2eD7ZY3AAIdzNaok5BRJgEkRSJJEcmBDUZE2TTIZAVsR4lKaL1Z9xUqeBAgy9gDrgBsAIBYOAQAkoCBcgKAgXCCiCXACrtX5UvD1LOGfuruKm1n+il4epJhZe6vjWnI4Ob9mlEOM+N+HoVsRRjNOMoqSaytPk7fcvIr7SUnUeWrNa31he2n+q8ivVVSzUasm9F8HZa/nZ+HaeVZtCPHUnCVJUqKnG082k24pZcsVZ2y6t5Xp7umo/D0Z5tKcElUe+kknSdkpq+6Vm3bs4cVr0p6tVpK60Vm4305a8H59g6GGen6es+drq+77n5lYklrYNTTldJQ1UV7umvC3C1jRuZGDw6il71ST/vfb+OJq3PX4HtljkOEQgXO9muUWT3IKBMAkiKQ+SIpARzRDKKJJvtIpPtQFetBFSpFfhFmvPtRTqT7UQkzKgG5u0ANq4XKCx6F9vRYX7hcoe3oPb0BfuFyiscg9uQF64XKccWn3EdTaEUc+XlYsU6vbS9cdrdQv3C5mfnenxaQ+O0YvVNNF8eamSN0natqWr3B2252oTfd6k2Fj7q1nu8PQyNvY1PDzS45fU28BK8I9yOPmz6xC9IZWPmlVfx8OF1uIK1Tjea7kWdpV0qrXd6EEsRE8q8NYQqXHNOxZp1EldKb70Qe1RG1MckikJaMcYm4xSer4qxp3OWweOUqqhx0l4G57cj2P+fO62/ljljpduImUnjkCxyPQZNugTFPCVU0W0wCRFIkkRyAhn3EUu4kmkQytzIFau+wpzl2fUuV2uf1KVRrmEmZuz6gMzLm/qAHNrFS5i+1S5mJT25hWr9bPwptklLbOFf61V662psp+tT5W8Ja/tcuYqxUuZkfnqhvUK0v5Wgp7cpP/d63iP1q/n/Dwls+1y5ixxcuZmfniG9Yae7ixlbatWTWSiox5MrOf4rP+Jin5dbSqe6jP2nilHjvIfzjOCh1ijaStpwZz+3cbo/ofH8jHkvnny+8vXw68fRn7V2u4t+9x0LfRzbcptwkzjdo1b2d+w1+iEG5uXBHu8LF4WjTm5FomJdntDEScGu47TZGOi6UJXXwo4Dakv0btzRJsetVUVC7tY6OZXdnHSfRrbXx2bEOSejat4aFGvjWrEeNWWpBdiKdeZxWiNLQse2ybJI12+PEzoyLFNmWkpcBjLY63Dq152uaUsXLmc3S/wDn2508y/w2+w2GenwI1Fv6Uy/Za9slzHLFy5lFyFjI9Fi63ZG2YqybOho7QhLijzqFC+64XrQ+GTIHpXtEeYjqrmeay2tiI8Rr6S11wuQl6NOfaiCc+485qdMKy3xZWqdN6i/VfkRseiV593mVJ1F2eZ53V6cT/ZZSqdNJvgRtOnpnWLs8wPLv6Yz5eoo2abThBblHyHRS5LyIUuYKS7TRCe8VyF6xdhVs+A5RYFh1F2AqhDYRx7QJ8XUcoZW927sOP2tj96vZrtWpobexzhG0XqcFjHKTbbep5uXjYr5PKO3XTLetdNXDUJ4mVorS+rO+2Pg40aait9tTyrAYypRknFtHouwdp9dBXfvHXipWvTG9ps09pSvBq/FGlseF0vetouRlVqcprKkrt6G/sjZ1XKvcfecnMn6tFOmZtiplrJSlujF7uG4z69VaXklvWum7RnRbQ2HKpVTbillUdbtvsM/GbBkrXcGtVpmvrvOS0xpZl0XdJ3unruH+0Oyab3NpWXBpNebLkdk1Eklltu+Kw+nsarwin3ST7TLcJUcPC+MpO+vUzvw3Jaf9xf65EMMDWhjKUpQy01SnG7aau09NBFbkenwepZ5EzqoWFRXIH3IWPcdzNvYOVy07Gfgqi7fqWpV+SZKDK1OPIqzoRfAlnU7GNzPlZdxAzMThY8ihUwkORp4uRRlU7/IiUsrF4WC4IzamFjyNrErjYoVl3eRAz/ZY8gLHigCW5Kp+N32jXP8AvLub19TOS42t4scovnfzLIX1VS1zW7riPFL8b/Upxi9z+lyRQXPzCVh4tL9r6Ec8XfdfzYzq0vwxeqiuD82QMjacHN6pmFjMMdZXpq+5/jxM3F4ZHFMTF3TWY8XKzodh0/RBNSaRSeE7Ta2LRy8V9Dpoxs3cTiZ0YurGzkty0s3yehpYLpzTso1c9CVraXnBv+Vv0Oc2y31eje9bkkXNjU046xTuranHzKRNolbHPo26/SKEmpRr0mlzzQf1sZOP2zGdoyqU5L+ImUto4aPWpLRNLddGdisLbc2jm/Tj5X8vw6LDbUowVs1JK2uWerfBWvqS0ukkI7nFrlCnOXojkoYdcZSv4lqhTtreRlOCP3Snz/Dr8d0rlVp06cKEtbxnVn1cLJ6aRTzeZnxb5fVfeY+Hlesrt5VHdrvNHTh/5M9Hg0ilZiGWWdysNvl9f9RI7+XivvKyklvt4KQ6Mo3/ANGdzJu4OnfXM33lpRtx+q+8yMLK2qTXcmaPWO3HyX2koPVu196Yk5rj6MinUdtU39PQryqccr8b/aQIsY48/CxUbjzt4Bia64ryZTlUjwSXi7kSkzGRjz+tvoZ04Lm/UsV6iZRm1y8gHZO1gQZ48vx5gQlqr7R64gBYOQsRQEITIZzAAK9Uq1wA57e5tXpUNHAgBrVSUu0/leKL2x/hXcgA5OX3CaK+0vnLuRQr7wA5vsujgT/qgBmJsH8f8panvAD0OJ1LO/ZHv8B9LeAHWo18ITsAJQbUIa/woUCEsjElR/eAAUMVv8Si97FAhIAAIH//2Q==',
            'description' => 'A fast-absorbing, non-greasy body oil that locks in moisture and leaves your skin with a beautiful, healthy sheen.'
        ],
        [
            'id' => 8,
            'name' => 'Calming Lavender Body Wash',
            'category' => 'Body Care',
            'price' => 20.00,
            'image' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&q=80&w=800',
            'description' => 'A gentle body wash enriched with soothing lavender extract to relax your senses while cleansing the skin without drying it out.'
        ],
        
        // Products added from Cosmo Store Egypt Link
        [
            'id' => 9,
            'name' => 'The Ordinary Glycolic Acid 7% Exfoliating Toner 240ml',
            'category' => 'Skincare',
            'price' => 500.00,
            'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&q=80&w=800',
            'description' => 'تونر ذا اوردينارى جليكوليك اسيد للتقشير اللطيف وتحسين نضارة البشرة.'
        ],
        [
            'id' => 10,
            'name' => 'The Ordinary Niacinamide 10% + Zinc 1% Serum 30ml',
            'category' => 'Skincare',
            'price' => 350.00,
            'image' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&q=80&w=800',
            'description' => 'سيروم نياسيناميد من ذا اورديناري لتقليل التصبغات وموازنة الدهون.'
        ],
        [
            'id' => 11,
            'name' => 'Bio Soft Aloe Vera Gel 500ml',
            'category' => 'Skincare',
            'price' => 150.00,
            'image' => 'data:image/webp;base64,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',
            'description' => 'جل صبار بايو سوفت لتهدئة وترطيب البشرة بفعالية.'
        ],
        [
            'id' => 12,
            'name' => 'Farm Stay Oil Free Sun Cream 70gm',
            'category' => 'Skincare',
            'price' => 250.00,
            'image' => 'data:image/webp;base64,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',
            'description' => 'صن بلوك فارم ستاي اويل فري للبشرة الدهنية و المختلطة، حماية بدون لمعان.'
        ],
        [
            'id' => 13,
            'name' => 'Arencia Fresh Blue Hyssop Rice Mochi Cleanser 120g',
            'category' => 'Skincare',
            'price' => 450.00,
            'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&q=80&w=800',
            'description' => 'ارنسيا غسول منظف بالهيسوب الأزرق لبشرة ناعمة ونقية.'
        ],
        [
            'id' => 14,
            'name' => 'ابرة البثور السوداء',
            'category' => 'Skincare',
            'price' => 30.00,
            'image' => 'https://images.unsplash.com/photo-1617897903246-719242758050?auto=format&fit=crop&q=80&w=800',
            'description' => 'إبرة دقيقة لإزالة البثور السوداء والرؤوس البيضاء بأمان.'
        ],
        [
            'id' => 15,
            'name' => 'Moist-1 Hydrating Foam Cleanser 150ml',
            'category' => 'Skincare',
            'price' => 210.00,
            'image' => 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcTU6rQo-T63u0Y0TWDzav2upp6BZDF9FDSnAL_mrvUUwkh4WaXXRcY8Wtraq7Ao17ZEFgwbyW6XgAzWbNyWC8Mk3cqYPV-rn37jv3c6pBE-8fX9TNN6aspHX8H1rqpdOaCXWPSHTbzQ&usqp=CAc',
            'description' => 'غسول مويست وان الفوم يزيل الشوائب بلطف ويرطب بعمق.'
        ],
        [
            'id' => 16,
            'name' => 'The Ordinary AHA 30% + BHA 2% Peeling Solution 30ml',
            'category' => 'Skincare',
            'price' => 450.00,
            'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&q=80&w=800',
            'description' => 'مقشر ذا اورديناري الأحمر بأحماض الفواكه لتقشير عميق ونضارة سريعة.'
        ],
        [
            'id' => 17,
            'name' => 'Anua Hydrating Gentle Foaming Cleanser 150ml',
            'category' => 'Skincare',
            'price' => 550.00,
            'image' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&q=80&w=800',
            'description' => 'غسول انوا الفوم المرطب لبشرة نقية ومتوازنة الترطيب.'
        ],
        [
            'id' => 18,
            'name' => 'Purederm Nose Pore Strips 6 strips',
            'category' => 'Skincare',
            'price' => 120.00,
            'image' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&q=80&w=800',
            'description' => 'بيورديرم لزقات إزالة الرؤوس السوداء للأنف، 6 لصقات فعالة.'
        ],
        [
            'id' => 19,
            'name' => 'Anua Heartleaf + Enzyme Pore Clay Pack 100ml',
            'category' => 'Skincare',
            'price' => 640.00,
            'image' => 'https://encrypted-tbn2.gstatic.com/shopping?q=tbn:ANd9GcRSroytCTGJJougQOStZZZu_Csy0cyNPu-oEu5dJNlCzWpidl-psp8yWY-nXovo-Krcq_W7wzB4T-lF6eebRMegZG9pVwhHHZM4h2IZqMh5zifptsivGWxIiVXd5_bMdfuu&usqp=CAc',
            'description' => 'انوا ماسك الطمي الكوري للعناية بمسام البشرة الدهنية.'
        ],
        [
            'id' => 20,
            'name' => 'COSRX AHA BHA Vitamin C Daily Toner 150ml',
            'category' => 'Skincare',
            'price' => 480.00,
            'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&q=80&w=800',
            'description' => 'كوزركس تونر بفيتامين سي وأحماض الفواكه للاستخدام اليومي وتفتيح التصبغات.'
        ],
        [
            'id' => 21,
            'name' => 'COSRX Acne Master Patches',
            'category' => 'Skincare',
            'price' => 160.00,
            'image' => 'https://images.unsplash.com/photo-1617897903246-719242758050?auto=format&fit=crop&q=80&w=800',
            'description' => 'لصقات كوزركس الفعالة جداً لامتصاص التهابات الحبوب وتقليل حجمها سريعاً.'
        ],
        [
            'id' => 22,
            'name' => 'Bio Soft Face & Body Scrub 500ml',
            'category' => 'Body Care',
            'price' => 185.00,
            'image' => 'data:image/jpeg;base64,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',
            'description' => 'سكراب بايو سوفت الفعال للبشرة والجسم، يزيل الخلايا الميتة.'
        ],
        [
            'id' => 23,
            'name' => 'Leylak Eye Contour Gel 15ml',
            'category' => 'Skincare',
            'price' => 220.00,
            'image' => 'https://eg.jumia.is/unsafe/fit-in/680x680/filters:fill(white)/product/48/2457331/1.jpg?2442',
            'description' => 'كريم ليلاك العناية الفائقة بمحيط العين لتقليل خطوط التجاعيد والانتفاخات.'
        ],
        [
            'id' => 24,
            'name' => 'Medicube PDRN Pink Collagen Exosome Shot 2000 30ml',
            'category' => 'Skincare',
            'price' => 850.00,
            'image' => 'data:image/webp;base64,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',
            'description' => 'ميدي كيوب بينك كولاجين اكسوسوم لتعزيز شباب ونضارة البشرة بشكل ملحوظ.'
        ],
        [
            'id' => 25,
            'name' => 'Lebelage Truly Serum 35ml',
            'category' => 'Skincare',
            'price' => 180.00,
            'image' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&q=80&w=800',
            'description' => 'لابيلاج سيرم لتغذية عميقة ومظهر صحي ممتلئ للبشرة.'
        ],
        [
            'id' => 26,
            'name' => 'Bobai Extra Lightening Sun Screen Gel 50gm',
            'category' => 'Skincare',
            'price' => 140.00,
            'image' => 'data:image/avif;base64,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',
            'description' => 'صن بلوك بوباي اكسترا لايتينينج يوفر حماية عالية من الشمس بالإضافة لخصائص التفتيح.'
        ],
        [
            'id' => 27,
            'name' => 'Eva Sheet Mask 3pcs',
            'category' => 'Skincare',
            'price' => 75.00,
            'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&q=80&w=800',
            'description' => 'ايفا شيت ماسك للبشرة 3 قطع، ترطيب مكثف وعبوة اقتصادية لعناية سريعة.'
        ],
        [
            'id' => 28,
            'name' => 'The Ordinary Alpha Arbutin + HA Serum 30ml',
            'category' => 'Skincare',
            'price' => 400.00,
            'image' => 'https://images.unsplash.com/photo-1617897903246-719242758050?auto=format&fit=crop&q=80&w=800',
            'description' => 'سيرم ذا اوردينارى الفا اربيوتين بتركيز عالي لعلاج التصبغات وتوحيد لون البشرة.'
        ],
        // Makeup
        [
            'id' => 29,
            'name' => 'Flawless Finish Liquid Foundation',
            'category' => 'Makeup',
            'price' => 450.00,
            'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&q=80&w=800',
            'description' => 'كريم أساس سائل بتغطية مثالية يدوم طويلاً.'
        ],
        [
            'id' => 30,
            'name' => 'Velvet Matte Lipstick',
            'category' => 'Makeup',
            'price' => 250.00,
            'image' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?auto=format&fit=crop&q=80&w=800',
            'description' => 'أحمر شفاه مطفي ناعم بلون غني ومخملي.'
        ],
        [
            'id' => 31,
            'name' => 'Volumizing Waterproof Mascara',
            'category' => 'Makeup',
            'price' => 210.00,
            'image' => 'data:image/avif;base64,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',
            'description' => 'ماسكارا مكثفة ومقاومة للماء لرموش أطول وجذابة.'
        ],
        [
            'id' => 32,
            'name' => 'Sunset Glow Eyeshadow Palette',
            'category' => 'Makeup',
            'price' => 600.00,
            'image' => 'data:image/avif;base64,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',
            'description' => 'باليت ظلال عيون بألوان دافئة تناسب جميع المناسبات.'
        ]
        ,
        // Electronics
        [
            'id' => 33,
            'name' => 'Wireless Noise-Canceling Headphones',
            'category' => 'Electronics',
            'price' => 1200.00,
            'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&q=80&w=800',
            'description' => 'High-quality wireless headphones with active noise cancellation.'
        ],
        [
            'id' => 34,
            'name' => 'Smart Watch Series X',
            'category' => 'Electronics',
            'price' => 850.00,
            'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&q=80&w=800',
            'description' => 'Fitness tracker and smart watch with heart rate monitor.'
        ],
        // Fashion
        [
            'id' => 35,
            'name' => 'Classic Leather Tote Bag',
            'category' => 'Fashion',
            'price' => 350.00,
            'image' => 'https://images.unsplash.com/photo-1584916201218-f4242ceb4809?auto=format&fit=crop&q=80&w=800',
            'description' => 'Elegant and spacious leather tote bag for everyday use.'
        ],
        [
            'id' => 36,
            'name' => 'Men\'s Casual Sneakers',
            'category' => 'Fashion',
            'price' => 450.00,
            'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&q=80&w=800',
            'description' => 'Comfortable and stylish sneakers suitable for walking.'
        ],
        // Fragrances
        [
            'id' => 37,
            'name' => 'Midnight Rose Perfume 50ml',
            'category' => 'Fragrances',
            'price' => 700.00,
            'image' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&q=80&w=800',
            'description' => 'A sweet and floral fragrance for special evenings.'
        ],
        [
            'id' => 38,
            'name' => 'Ocean Breeze Cologne 100ml',
            'category' => 'Fragrances',
            'price' => 500.00,
            'image' => 'https://images.unsplash.com/photo-1563170351-be82bc888aa4?auto=format&fit=crop&q=80&w=800',
            'description' => 'Fresh and aquatic scent perfect for daily wear.'
        ],
        // Home & Kitchen
        [
            'id' => 39,
            'name' => 'Ceramic Non-Stick Pan Set',
            'category' => 'Home-Kitchen',
            'price' => 850.00,
            'image' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&q=80&w=800',
            'description' => 'Durable non-stick pan set, safe for all stove types.'
        ],
        [
            'id' => 40,
            'name' => 'Aromatherapy Diffuser & Humidifier',
            'category' => 'Home-Kitchen',
            'price' => 250.00,
            'image' => 'https://images.unsplash.com/photo-1608514101908-11116c9688df?auto=format&fit=crop&q=80&w=800',
            'description' => 'Relaxing oil diffuser with LED lights and auto-shutoff.'
        ]
    ];

    public function index(Request $request)
    {
        $query = $request->query('search');
        $products = collect($this->products);

        if ($query) {
            $products = $products->filter(function ($item) use ($query) {
                return stripos($item['name'], $query) !== false || 
                       stripos($item['category'], $query) !== false ||
                       stripos($item['description'], $query) !== false;
            });
        }

        $groupedProducts = $products->groupBy('category');

        return view('home', ['groupedProducts' => $groupedProducts, 'searchQuery' => $query]);
    }

    public function show($id)
    {
        $product = collect($this->products)->firstWhere('id', (int)$id);
        
        if (!$product) {
            abort(404);
        }

        return view('product', ['product' => $product, 'products' => $this->products]);
    }

    public function category($name)
    {
        $categoryName = str_replace('-', ' ', $name);
        
        $products = collect($this->products)->filter(function ($item) use ($categoryName) {
            return strtolower($item['category']) === strtolower($categoryName);
        });

        if ($products->isEmpty()) {
            abort(404);
        }

        $categoryTitle = ucwords($categoryName);

        return view('category', ['products' => $products, 'categoryName' => $categoryTitle]);
    }

    public function checkout()
    {
        return view('checkout');
    }
}
