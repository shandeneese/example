 Scanner sc = new Scanner(System.in);

        // Expanded menu (parallel arrays)
        String[] menu = {
            "Hotdog", "Siomai", "Burger", "Fries", 
            "Softdrinks", "Iced Tea", "Juice", 
            "Donut", "Ice Cream"
        };
        int[] price = {25, 10, 50, 30, 20, 25, 30, 15, 40};

        // Purchased items
        String[] purchased = new String[100];
        int purchaseCount = 0;

        boolean ordering = true; // while loop condition

        while (ordering) {
            // Display menu
            System.out.println("\n========= CAFETERIA MENU =========");
            for (int i = 0; i < menu.length; i++) {
                System.out.println("[" + (i + 1) + "] " + menu[i] + " - " + price[i] + " pesos");
            }
            System.out.println("[0] Checkout");
            System.out.println("==================================");

            // Ask for choice
            System.out.print("Enter your choice: ");
            int choice = sc.nextInt();

            if (choice == 0) { 
                ordering = false; // exit loop if checkout
                break;
            }

            if (choice < 1 || choice > menu.length) {
                System.out.println("Invalid choice! Try again.");
                continue;
            }

            // Quantity input
            System.out.println("You chose: " + menu[choice - 1] + " (" + price[choice - 1] + " pesos each)");
            System.out.print("Enter quantity: ");
            int quantity = sc.nextInt();

            int subtotal = price[choice - 1] * quantity;

            // Save purchased item
            purchased[purchaseCount] = menu[choice - 1] + " x " + quantity + " = " + subtotal + " pesos";
            purchaseCount++;

            System.out.println(menu[choice - 1] + " added to cart!");
        }

        // Compute total
        int subtotalAll = 0;
        for (int i = 0; i < purchaseCount; i++) {
            String[] parts = purchased[i].split(" = ");
            subtotalAll += Integer.parseInt(parts[1].replace(" pesos", ""));
        }

        // VAT
        int vat = (subtotalAll * 12) / 100;
        int totalWithVat = subtotalAll + vat;

        // Discount
        int discount;
        if (totalWithVat >= 200) {
            discount = (totalWithVat * 35) / 100;   // 35% discount
        } else {
            discount = (totalWithVat * 25) / 100;   // 25% discount
        }
        int finalTotal = totalWithVat - discount;

        // Show purchased items
        System.out.println("\n========= PURCHASED ITEMS =========");
        for (int i = 0; i < purchaseCount; i++) {
            System.out.println(purchased[i]);
        }
        System.out.println("===================================");
        System.out.println("Subtotal: " + subtotalAll);
        System.out.println("VAT (12%): " + vat);
        System.out.println("Total with VAT: " + totalWithVat);
        System.out.println("Discount: -" + discount);
        System.out.println("Final Total: " + finalTotal);

        // Payment
        System.out.print("\nEnter cash: ");
        int cash = sc.nextInt();
        int change = cash - finalTotal;

        if (change < 0) {
            System.out.println("Not enough cash! You still owe: " + (-change));
        } else {
            System.out.println("Your change is: " + change);
        }

        System.out.println("=========== THANK YOU! ===========");
    }
