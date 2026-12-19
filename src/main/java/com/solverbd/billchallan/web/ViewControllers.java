package com.solverbd.billchallan.web;

import com.solverbd.billchallan.dashboard.DashboardService;
import com.solverbd.billchallan.identity.UserService;
import com.solverbd.billchallan.security.CurrentUser;
import com.solverbd.billchallan.settings.SettingsService;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;

/**
 * Server-side page routes. All pages are thin shells; live data is loaded over the REST API with AJAX.
 */
@Controller
public class ViewControllers {

    private final SettingsService settingsService;
    private final DashboardService dashboardService;
    private final CurrentUser currentUser;
    private final UserService userService;

    public ViewControllers(SettingsService settingsService, DashboardService dashboardService,
                           CurrentUser currentUser, UserService userService) {
        this.settingsService = settingsService;
        this.dashboardService = dashboardService;
        this.currentUser = currentUser;
        this.userService = userService;
    }

    @GetMapping("/login")
    public String login(Model model) {
        model.addAttribute("companyName", settingsService.getOrCreate().getCompanyName());
        return "login";
    }

    @GetMapping("/")
    public String root() {
        return "redirect:/dashboard";
    }

    @GetMapping("/dashboard")
    public String dashboard(Model model) {
        model.addAttribute("pageTitle", "Dashboard");
        model.addAttribute("activeMenu", "dashboard");
        model.addAttribute("company", settingsService.getCurrent());
        return "dashboard/index";
    }

    @GetMapping("/profile")
    public String profile(Model model) {
        model.addAttribute("pageTitle", "My Profile");
        model.addAttribute("activeMenu", "profile");
        model.addAttribute("profile", userService.toResponse(userService.get(currentUser.id())));
        return "profile/index";
    }

    @GetMapping("/users")
    public String users(Model model) {
        model.addAttribute("pageTitle", "Users");
        model.addAttribute("activeMenu", "users");
        return "identity/users";
    }

    @GetMapping("/roles")
    public String roles(Model model) {
        model.addAttribute("pageTitle", "Roles & Permissions");
        model.addAttribute("activeMenu", "roles");
        return "identity/roles";
    }

    @GetMapping("/parties")
    public String parties(Model model) {
        model.addAttribute("pageTitle", "Parties");
        model.addAttribute("activeMenu", "parties");
        return "party/parties";
    }

    @GetMapping("/parties/{id}")
    public String partyDetail(@PathVariable Long id, Model model) {
        model.addAttribute("pageTitle", "Party Statement");
        model.addAttribute("activeMenu", "parties");
        model.addAttribute("partyId", id);
        return "party/party-detail";
    }

    @GetMapping("/suppliers")
    public String suppliers(Model model) {
        model.addAttribute("pageTitle", "Suppliers");
        model.addAttribute("activeMenu", "suppliers");
        return "supplier/suppliers";
    }

    @GetMapping("/products")
    public String products(Model model) {
        model.addAttribute("pageTitle", "Products");
        model.addAttribute("activeMenu", "products");
        return "product/products";
    }

    @GetMapping("/parcels")
    public String parcels(Model model) {
        model.addAttribute("pageTitle", "Parcels");
        model.addAttribute("activeMenu", "parcels");
        return "parcel/parcels";
    }

    @GetMapping("/parcel-returns")
    public String parcelReturns(Model model) {
        model.addAttribute("pageTitle", "Parcel Returns");
        model.addAttribute("activeMenu", "parcel-returns");
        return "parcel/parcel-returns";
    }

    @GetMapping("/quotations")
    public String quotations(Model model) {
        model.addAttribute("pageTitle", "Quotations");
        model.addAttribute("activeMenu", "quotations");
        return "quotation/quotations";
    }

    @GetMapping("/quotations/new")
    public String quotationNew(Model model) {
        model.addAttribute("pageTitle", "New Quotation");
        model.addAttribute("activeMenu", "quotations");
        model.addAttribute("quotationId", null);
        return "quotation/quotation-form";
    }

    @GetMapping("/quotations/{id}/edit")
    public String quotationEdit(@PathVariable Long id, Model model) {
        model.addAttribute("pageTitle", "Edit Quotation");
        model.addAttribute("activeMenu", "quotations");
        model.addAttribute("quotationId", id);
        return "quotation/quotation-form";
    }

    @GetMapping("/quotations/{id}")
    public String quotationView(@PathVariable Long id, Model model) {
        model.addAttribute("pageTitle", "Quotation Print");
        model.addAttribute("activeMenu", "quotations");
        model.addAttribute("quotationId", id);
        return "quotation/quotation-print";
    }

    @GetMapping("/work-orders")
    public String workOrders(Model model) {
        model.addAttribute("pageTitle", "Work Orders");
        model.addAttribute("activeMenu", "work-orders");
        return "sales/work-orders";
    }

    @GetMapping("/bills")
    public String bills(Model model) {
        model.addAttribute("pageTitle", "Bills");
        model.addAttribute("activeMenu", "bills");
        return "sales/bills";
    }

    @GetMapping("/bills/new")
    public String billNew(Model model) {
        model.addAttribute("pageTitle", "New Bill / Work Order");
        model.addAttribute("activeMenu", "bills");
        model.addAttribute("billId", null);
        return "sales/bill-form";
    }

    @GetMapping("/bills/{id}/edit")
    public String billEdit(@PathVariable Long id, Model model) {
        model.addAttribute("pageTitle", "Edit Bill / Work Order");
        model.addAttribute("activeMenu", "bills");
        model.addAttribute("billId", id);
        return "sales/bill-form";
    }

    @GetMapping("/bills/{id}")
    public String billView(@PathVariable Long id, Model model) {
        model.addAttribute("pageTitle", "Bill Print");
        model.addAttribute("activeMenu", "bills");
        model.addAttribute("billId", id);
        return "sales/bill-print";
    }

    @GetMapping("/challans")
    public String challans(Model model) {
        model.addAttribute("pageTitle", "Challans");
        model.addAttribute("activeMenu", "challans");
        return "sales/challans";
    }

    @GetMapping("/challans/{id}")
    public String challanView(@PathVariable Long id, Model model) {
        model.addAttribute("pageTitle", "Challan Print");
        model.addAttribute("activeMenu", "challans");
        model.addAttribute("challanId", id);
        return "sales/challan-print";
    }

    @GetMapping("/money-receipts")
    public String moneyReceipts(Model model) {
        model.addAttribute("pageTitle", "Money Receipts");
        model.addAttribute("activeMenu", "money-receipts");
        return "finance/money-receipts";
    }

    @GetMapping("/money-receipts/new")
    public String moneyReceiptNew(Model model) {
        model.addAttribute("pageTitle", "New Money Receipt");
        model.addAttribute("activeMenu", "money-receipts");
        model.addAttribute("receiptId", null);
        return "finance/money-receipt-form";
    }

    @GetMapping("/money-receipts/{id}/edit")
    public String moneyReceiptEdit(@PathVariable Long id, Model model) {
        model.addAttribute("pageTitle", "Edit Money Receipt");
        model.addAttribute("activeMenu", "money-receipts");
        model.addAttribute("receiptId", id);
        return "finance/money-receipt-form";
    }

    @GetMapping("/money-receipts/{id}")
    public String moneyReceiptView(@PathVariable Long id, Model model) {
        model.addAttribute("pageTitle", "Money Receipt Print");
        model.addAttribute("activeMenu", "money-receipts");
        model.addAttribute("receiptId", id);
        return "finance/money-receipt-print";
    }

    @GetMapping("/sales-returns")
    public String salesReturns(Model model) {
        model.addAttribute("pageTitle", "Sales Returns");
        model.addAttribute("activeMenu", "sales-returns");
        return "salesreturn/sales-returns";
    }

    @GetMapping("/reports")
    public String reports(Model model) {
        model.addAttribute("pageTitle", "Reports");
        model.addAttribute("activeMenu", "reports");
        return "report/reports";
    }

    @GetMapping("/settings")
    public String settings(Model model) {
        model.addAttribute("pageTitle", "Settings");
        model.addAttribute("activeMenu", "settings");
        return "settings/settings";
    }

    @GetMapping("/settings/authorities")
    public String authorities(Model model) {
        model.addAttribute("pageTitle", "Authorizers & Signatures");
        model.addAttribute("activeMenu", "settings-authorities");
        return "settings/authorities";
    }

    @GetMapping("/settings/audit")
    public String audit(Model model) {
        model.addAttribute("pageTitle", "Audit Trail");
        model.addAttribute("activeMenu", "settings-audit");
        return "settings/audit";
    }
}
