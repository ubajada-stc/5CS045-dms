<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* driver/deliveries/view.twig */
class __TwigTemplate_1991ea98135a6df5e3c60acddff2f025 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'content' => [$this, 'block_content'],
            'stylesheets' => [$this, 'block_stylesheets'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "layouts/base.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("layouts/base.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Delivery Details - ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["app_name"] ?? null), "html", null, true);
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "<div class=\"page-header\">
    <h1>Delivery Details</h1>
    <div class=\"header-actions\">
        <a href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("deliveries"), "html", null, true);
        yield "\" class=\"btn btn-secondary\">Back to Deliveries</a>
    </div>
</div>

<!-- Order Information Card -->
<div class=\"card\">
    <h2>Order Information</h2>
    <div class=\"info-grid\">
        <div class=\"info-item\">
            <label>Order Number:</label>
            <strong>";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getOrderNumber", [], "method", false, false, false, 19));
        yield "</strong>
        </div>
        <div class=\"info-item\">
            <label>Status:</label>
            ";
        // line 23
        $context["statusClass"] = "badge-secondary";
        // line 24
        yield "            ";
        $context["statusLabel"] = Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getStatus", [], "method", false, false, false, 24));
        // line 25
        yield "
            ";
        // line 26
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getStatus", [], "method", false, false, false, 26) == "assigned")) {
            // line 27
            yield "                ";
            $context["statusClass"] = "badge-info";
            // line 28
            yield "            ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getStatus", [], "method", false, false, false, 28) == "picked_up")) {
            // line 29
            yield "                ";
            $context["statusClass"] = "badge-primary";
            // line 30
            yield "                ";
            $context["statusLabel"] = "Picked Up";
            // line 31
            yield "            ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getStatus", [], "method", false, false, false, 31) == "in_transit")) {
            // line 32
            yield "                ";
            $context["statusClass"] = "badge-warning";
            // line 33
            yield "                ";
            $context["statusLabel"] = "In Transit";
            // line 34
            yield "            ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getStatus", [], "method", false, false, false, 34) == "delivered")) {
            // line 35
            yield "                ";
            $context["statusClass"] = "badge-success";
            // line 36
            yield "            ";
        }
        // line 37
        yield "
            <span class=\"badge ";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusClass"] ?? null), "html", null, true);
        yield "\">
                ";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusLabel"] ?? null), "html", null, true);
        yield "
            </span>
        </div>
        <div class=\"info-item\">
            <label>Created:</label>
            <p>
                ";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getCreatedAt", [], "method", false, false, false, 45), "M d, Y g:i A"), "html", null, true);
        yield "
            </p>
        </div>
        ";
        // line 48
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getScheduledPickupTime", [], "method", false, false, false, 48)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 49
            yield "        <div class=\"info-item\">
            <label>Scheduled Pickup:</label>
            <p>
                ";
            // line 52
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getScheduledPickupTime", [], "method", false, false, false, 52), "M d, Y g:i A"), "html", null, true);
            yield "
            </p>
        </div>
        ";
        }
        // line 56
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getScheduledDeliveryTime", [], "method", false, false, false, 56)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 57
            yield "        <div class=\"info-item\">
            <label>Scheduled Delivery:</label>
            <p>
                ";
            // line 60
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getScheduledDeliveryTime", [], "method", false, false, false, 60), "M d, Y g:i A"), "html", null, true);
            yield "
            </p>
        </div>
        ";
        }
        // line 64
        yield "    </div>
</div>

<!-- Pickup Details -->
<div class=\"card\">
    <h2>Pickup Information</h2>
    <div class=\"info-grid\">
        <div class=\"info-item full-width\">
            <label>Pickup Address:</label>
            <p>";
        // line 73
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPickupAddress", [], "method", false, false, false, 73));
        yield "</p>
        </div>
        ";
        // line 75
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPickupContactName", [], "method", false, false, false, 75)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 76
            yield "        <div class=\"info-item\">
            <label>Contact Name:</label>
            <p>";
            // line 78
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPickupContactName", [], "method", false, false, false, 78));
            yield "</p>
        </div>
        ";
        }
        // line 81
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPickupContactPhone", [], "method", false, false, false, 81)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 82
            yield "        <div class=\"info-item\">
            <label>Contact Phone:</label>
            <p><a href=\"tel:";
            // line 84
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPickupContactPhone", [], "method", false, false, false, 84));
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPickupContactPhone", [], "method", false, false, false, 84));
            yield "</a></p>
        </div>
        ";
        }
        // line 87
        yield "    </div>
</div>

<!-- Delivery Details -->
<div class=\"card\">
    <h2>Delivery Information</h2>
    <div class=\"info-grid\">
        <div class=\"info-item full-width\">
            <label>Delivery Address:</label>
            <p>";
        // line 96
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getDeliveryAddress", [], "method", false, false, false, 96));
        yield "</p>
        </div>
        ";
        // line 98
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getDeliveryContactName", [], "method", false, false, false, 98)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 99
            yield "        <div class=\"info-item\">
            <label>Contact Name:</label>
            <p>";
            // line 101
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getDeliveryContactName", [], "method", false, false, false, 101));
            yield "</p>
        </div>
        ";
        }
        // line 104
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getDeliveryContactPhone", [], "method", false, false, false, 104)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 105
            yield "        <div class=\"info-item\">
            <label>Contact Phone:</label>
            <p><a href=\"tel:";
            // line 107
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getDeliveryContactPhone", [], "method", false, false, false, 107));
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getDeliveryContactPhone", [], "method", false, false, false, 107));
            yield "</a></p>
        </div>
        ";
        }
        // line 110
        yield "    </div>
</div>

<!-- Package Details -->
<div class=\"card\">
    <h2>Package Information</h2>
    <div class=\"info-grid\">
        ";
        // line 117
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPackageDescription", [], "method", false, false, false, 117)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 118
            yield "        <div class=\"info-item\">
            <label>Package Description:</label>
            <p>";
            // line 120
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPackageDescription", [], "method", false, false, false, 120));
            yield "</p>
        </div>
        ";
        }
        // line 123
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPackageWeight", [], "method", false, false, false, 123)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 124
            yield "        <div class=\"info-item\">
            <label>Weight:</label>
            <p>";
            // line 126
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPackageWeight", [], "method", false, false, false, 126));
            yield " kg</p>
        </div>
        ";
        }
        // line 129
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPackageSize", [], "method", false, false, false, 129)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 130
            yield "        <div class=\"info-item\">
            <label>Package Size:</label>
            <p>";
            // line 132
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPackageSize", [], "method", false, false, false, 132));
            yield "</p>
        </div>
        ";
        }
        // line 135
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPrice", [], "method", false, false, false, 135)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 136
            yield "        <div class=\"info-item\">
            <label>Delivery Fee:</label>
            <p>\$";
            // line 138
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getPrice", [], "method", false, false, false, 138), 2), "html", null, true);
            yield "</p>
        </div>
        ";
        }
        // line 141
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getSpecialInstructions", [], "method", false, false, false, 141)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 142
            yield "        <div class=\"info-item full-width\">
            <label>Special Instructions:</label>
            <p>";
            // line 144
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::nl2br($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getSpecialInstructions", [], "method", false, false, false, 144), "html", null, true)));
            yield "</p>
        </div>
        ";
        }
        // line 147
        yield "    </div>
</div>

<!-- Status History -->
";
        // line 151
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["statusHistory"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 152
            yield "<div class=\"card\">
    <h2>Delivery Timeline</h2>
    <div class=\"timeline\">
        ";
            // line 155
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["statusHistory"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["history"]) {
                // line 156
                yield "            ";
                $context["statusInfo"] = CoreExtension::getAttribute($this->env, $this->source, $context["history"], "getStatusInfo", [], "method", false, false, false, 156);
                // line 157
                yield "            <div class=\"timeline-item\">
                <div class=\"timeline-icon\">
                    ";
                // line 159
                yield CoreExtension::getAttribute($this->env, $this->source, ($context["statusInfo"] ?? null), "icon", [], "any", false, false, false, 159);
                yield "
                </div>
                <div class=\"timeline-content\">
                    <div class=\"timeline-header\">
                        <strong>";
                // line 163
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["statusInfo"] ?? null), "label", [], "any", false, false, false, 163), "html", null, true);
                yield "</strong>
                        <span class=\"timeline-time\">";
                // line 164
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["history"], "getCreatedAt", [], "method", false, false, false, 164), "M d, Y g:i A"), "html", null, true);
                yield "</span>
                    </div>
                    ";
                // line 166
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["history"], "getNotes", [], "method", false, false, false, 166)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 167
                    yield "                        <div class=\"timeline-notes\">
                            ";
                    // line 168
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["history"], "getNotes", [], "method", false, false, false, 168));
                    yield "
                        </div>
                    ";
                }
                // line 171
                yield "                </div>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['history'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 174
            yield "    </div>
</div>
";
        }
        // line 177
        yield "
<!-- Status Update Form -->
";
        // line 179
        if (CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getStatus", [], "method", false, false, false, 179), ["assigned", "picked_up", "in_transit"])) {
            // line 180
            yield "<div class=\"card\">
    <h2>Update Delivery Status</h2>

    ";
            // line 183
            $context["nextStatus"] = "";
            // line 184
            yield "    ";
            $context["nextStatusLabel"] = "";
            // line 185
            yield "
    ";
            // line 186
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getStatus", [], "method", false, false, false, 186) == "assigned")) {
                // line 187
                yield "        ";
                $context["nextStatus"] = "picked_up";
                // line 188
                yield "        ";
                $context["nextStatusLabel"] = "Mark as Picked Up";
                // line 189
                yield "    ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getStatus", [], "method", false, false, false, 189) == "picked_up")) {
                // line 190
                yield "        ";
                $context["nextStatus"] = "in_transit";
                // line 191
                yield "        ";
                $context["nextStatusLabel"] = "Mark as In Transit";
                // line 192
                yield "    ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getStatus", [], "method", false, false, false, 192) == "in_transit")) {
                // line 193
                yield "        ";
                $context["nextStatus"] = "delivered";
                // line 194
                yield "        ";
                $context["nextStatusLabel"] = "Mark as Delivered";
                // line 195
                yield "    ";
            }
            // line 196
            yield "
    <form method=\"POST\" action=\"";
            // line 197
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("deliveries/update-status/" . CoreExtension::getAttribute($this->env, $this->source, ($context["delivery"] ?? null), "getGuid", [], "method", false, false, false, 197))), "html", null, true);
            yield "\" class=\"status-update-form\">
        <input type=\"hidden\" name=\"status\" value=\"";
            // line 198
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["nextStatus"] ?? null), "html", null, true);
            yield "\">

        <div class=\"form-group\">
            <label for=\"notes\">Notes (optional):</label>
            <textarea
                id=\"notes\"
                name=\"notes\"
                rows=\"3\"
                class=\"form-control\"
                placeholder=\"Add any notes about this status update...\"
            ></textarea>
        </div>

        <div class=\"form-actions\">
            <button type=\"submit\" class=\"btn btn-primary\">
                ";
            // line 213
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["nextStatusLabel"] ?? null), "html", null, true);
            yield "
            </button>
        </div>
    </form>
</div>
";
        }
        yield from [];
    }

    // line 221
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 222
        yield "<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0;
    font-size: 28px;
    color: #333;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 20px;
    color: #333;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.info-item {
    display: flex;
    flex-direction: column;
}

.info-item.full-width {
    grid-column: 1 / -1;
}

.info-item label {
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    font-size: 14px;
}

.info-item p,
.info-item strong {
    margin: 0;
    color: #333;
    font-size: 15px;
}

.info-item a {
    color: #007bff;
    text-decoration: none;
}

.info-item a:hover {
    text-decoration: underline;
}

.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
}

.badge-info {
    background-color: #17a2b8;
    color: white;
}

.badge-primary {
    background-color: #007bff;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.status-update-form {
    max-width: 600px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    font-family: inherit;
    resize: vertical;
}

.form-control:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.form-actions {
    margin-top: 20px;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
}

.timeline {
    position: relative;
    padding-left: 0;
}

.timeline-item {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    position: relative;
}

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 19px;
    top: 40px;
    bottom: -20px;
    width: 2px;
    background-color: #e0e0e0;
}

.timeline-icon {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #f8f9fa;
    border: 2px solid #007bff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    z-index: 1;
}

.timeline-content {
    flex: 1;
    padding-top: 5px;
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
}

.timeline-header strong {
    color: #333;
    font-size: 16px;
}

.timeline-time {
    color: #666;
    font-size: 13px;
}

.timeline-notes {
    color: #555;
    font-size: 14px;
    padding: 8px 12px;
    background-color: #f8f9fa;
    border-radius: 4px;
    margin-top: 5px;
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "driver/deliveries/view.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  503 => 222,  496 => 221,  484 => 213,  466 => 198,  462 => 197,  459 => 196,  456 => 195,  453 => 194,  450 => 193,  447 => 192,  444 => 191,  441 => 190,  438 => 189,  435 => 188,  432 => 187,  430 => 186,  427 => 185,  424 => 184,  422 => 183,  417 => 180,  415 => 179,  411 => 177,  406 => 174,  398 => 171,  392 => 168,  389 => 167,  387 => 166,  382 => 164,  378 => 163,  371 => 159,  367 => 157,  364 => 156,  360 => 155,  355 => 152,  353 => 151,  347 => 147,  341 => 144,  337 => 142,  334 => 141,  328 => 138,  324 => 136,  321 => 135,  315 => 132,  311 => 130,  308 => 129,  302 => 126,  298 => 124,  295 => 123,  289 => 120,  285 => 118,  283 => 117,  274 => 110,  266 => 107,  262 => 105,  259 => 104,  253 => 101,  249 => 99,  247 => 98,  242 => 96,  231 => 87,  223 => 84,  219 => 82,  216 => 81,  210 => 78,  206 => 76,  204 => 75,  199 => 73,  188 => 64,  181 => 60,  176 => 57,  173 => 56,  166 => 52,  161 => 49,  159 => 48,  153 => 45,  144 => 39,  140 => 38,  137 => 37,  134 => 36,  131 => 35,  128 => 34,  125 => 33,  122 => 32,  119 => 31,  116 => 30,  113 => 29,  110 => 28,  107 => 27,  105 => 26,  102 => 25,  99 => 24,  97 => 23,  90 => 19,  77 => 9,  72 => 6,  65 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}Delivery Details - {{ app_name }}{% endblock %}

{% block content %}
<div class=\"page-header\">
    <h1>Delivery Details</h1>
    <div class=\"header-actions\">
        <a href=\"{{ url('deliveries') }}\" class=\"btn btn-secondary\">Back to Deliveries</a>
    </div>
</div>

<!-- Order Information Card -->
<div class=\"card\">
    <h2>Order Information</h2>
    <div class=\"info-grid\">
        <div class=\"info-item\">
            <label>Order Number:</label>
            <strong>{{ delivery.getOrderNumber()|e }}</strong>
        </div>
        <div class=\"info-item\">
            <label>Status:</label>
            {% set statusClass = 'badge-secondary' %}
            {% set statusLabel = delivery.getStatus()|capitalize %}

            {% if delivery.getStatus() == 'assigned' %}
                {% set statusClass = 'badge-info' %}
            {% elseif delivery.getStatus() == 'picked_up' %}
                {% set statusClass = 'badge-primary' %}
                {% set statusLabel = 'Picked Up' %}
            {% elseif delivery.getStatus() == 'in_transit' %}
                {% set statusClass = 'badge-warning' %}
                {% set statusLabel = 'In Transit' %}
            {% elseif delivery.getStatus() == 'delivered' %}
                {% set statusClass = 'badge-success' %}
            {% endif %}

            <span class=\"badge {{ statusClass }}\">
                {{ statusLabel }}
            </span>
        </div>
        <div class=\"info-item\">
            <label>Created:</label>
            <p>
                {{ delivery.getCreatedAt()|format_datetime('M d, Y g:i A') }}
            </p>
        </div>
        {% if delivery.getScheduledPickupTime() %}
        <div class=\"info-item\">
            <label>Scheduled Pickup:</label>
            <p>
                {{ delivery.getScheduledPickupTime()|format_datetime('M d, Y g:i A') }}
            </p>
        </div>
        {% endif %}
        {% if delivery.getScheduledDeliveryTime() %}
        <div class=\"info-item\">
            <label>Scheduled Delivery:</label>
            <p>
                {{ delivery.getScheduledDeliveryTime()|format_datetime('M d, Y g:i A') }}
            </p>
        </div>
        {% endif %}
    </div>
</div>

<!-- Pickup Details -->
<div class=\"card\">
    <h2>Pickup Information</h2>
    <div class=\"info-grid\">
        <div class=\"info-item full-width\">
            <label>Pickup Address:</label>
            <p>{{ delivery.getPickupAddress()|e }}</p>
        </div>
        {% if delivery.getPickupContactName() %}
        <div class=\"info-item\">
            <label>Contact Name:</label>
            <p>{{ delivery.getPickupContactName()|e }}</p>
        </div>
        {% endif %}
        {% if delivery.getPickupContactPhone() %}
        <div class=\"info-item\">
            <label>Contact Phone:</label>
            <p><a href=\"tel:{{ delivery.getPickupContactPhone()|e }}\">{{ delivery.getPickupContactPhone()|e }}</a></p>
        </div>
        {% endif %}
    </div>
</div>

<!-- Delivery Details -->
<div class=\"card\">
    <h2>Delivery Information</h2>
    <div class=\"info-grid\">
        <div class=\"info-item full-width\">
            <label>Delivery Address:</label>
            <p>{{ delivery.getDeliveryAddress()|e }}</p>
        </div>
        {% if delivery.getDeliveryContactName() %}
        <div class=\"info-item\">
            <label>Contact Name:</label>
            <p>{{ delivery.getDeliveryContactName()|e }}</p>
        </div>
        {% endif %}
        {% if delivery.getDeliveryContactPhone() %}
        <div class=\"info-item\">
            <label>Contact Phone:</label>
            <p><a href=\"tel:{{ delivery.getDeliveryContactPhone()|e }}\">{{ delivery.getDeliveryContactPhone()|e }}</a></p>
        </div>
        {% endif %}
    </div>
</div>

<!-- Package Details -->
<div class=\"card\">
    <h2>Package Information</h2>
    <div class=\"info-grid\">
        {% if delivery.getPackageDescription() %}
        <div class=\"info-item\">
            <label>Package Description:</label>
            <p>{{ delivery.getPackageDescription()|e }}</p>
        </div>
        {% endif %}
        {% if delivery.getPackageWeight() %}
        <div class=\"info-item\">
            <label>Weight:</label>
            <p>{{ delivery.getPackageWeight()|e }} kg</p>
        </div>
        {% endif %}
        {% if delivery.getPackageSize() %}
        <div class=\"info-item\">
            <label>Package Size:</label>
            <p>{{ delivery.getPackageSize()|e }}</p>
        </div>
        {% endif %}
        {% if delivery.getPrice() %}
        <div class=\"info-item\">
            <label>Delivery Fee:</label>
            <p>\${{ delivery.getPrice()|number_format(2) }}</p>
        </div>
        {% endif %}
        {% if delivery.getSpecialInstructions() %}
        <div class=\"info-item full-width\">
            <label>Special Instructions:</label>
            <p>{{ delivery.getSpecialInstructions()|nl2br|e }}</p>
        </div>
        {% endif %}
    </div>
</div>

<!-- Status History -->
{% if statusHistory is not empty %}
<div class=\"card\">
    <h2>Delivery Timeline</h2>
    <div class=\"timeline\">
        {% for history in statusHistory %}
            {% set statusInfo = history.getStatusInfo() %}
            <div class=\"timeline-item\">
                <div class=\"timeline-icon\">
                    {{ statusInfo.icon|raw }}
                </div>
                <div class=\"timeline-content\">
                    <div class=\"timeline-header\">
                        <strong>{{ statusInfo.label }}</strong>
                        <span class=\"timeline-time\">{{ history.getCreatedAt()|format_datetime('M d, Y g:i A') }}</span>
                    </div>
                    {% if history.getNotes() %}
                        <div class=\"timeline-notes\">
                            {{ history.getNotes()|e }}
                        </div>
                    {% endif %}
                </div>
            </div>
        {% endfor %}
    </div>
</div>
{% endif %}

<!-- Status Update Form -->
{% if delivery.getStatus() in ['assigned', 'picked_up', 'in_transit'] %}
<div class=\"card\">
    <h2>Update Delivery Status</h2>

    {% set nextStatus = '' %}
    {% set nextStatusLabel = '' %}

    {% if delivery.getStatus() == 'assigned' %}
        {% set nextStatus = 'picked_up' %}
        {% set nextStatusLabel = 'Mark as Picked Up' %}
    {% elseif delivery.getStatus() == 'picked_up' %}
        {% set nextStatus = 'in_transit' %}
        {% set nextStatusLabel = 'Mark as In Transit' %}
    {% elseif delivery.getStatus() == 'in_transit' %}
        {% set nextStatus = 'delivered' %}
        {% set nextStatusLabel = 'Mark as Delivered' %}
    {% endif %}

    <form method=\"POST\" action=\"{{ url('deliveries/update-status/' ~ delivery.getGuid()) }}\" class=\"status-update-form\">
        <input type=\"hidden\" name=\"status\" value=\"{{ nextStatus }}\">

        <div class=\"form-group\">
            <label for=\"notes\">Notes (optional):</label>
            <textarea
                id=\"notes\"
                name=\"notes\"
                rows=\"3\"
                class=\"form-control\"
                placeholder=\"Add any notes about this status update...\"
            ></textarea>
        </div>

        <div class=\"form-actions\">
            <button type=\"submit\" class=\"btn btn-primary\">
                {{ nextStatusLabel }}
            </button>
        </div>
    </form>
</div>
{% endif %}
{% endblock %}

{% block stylesheets %}
<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0;
    font-size: 28px;
    color: #333;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 20px;
    color: #333;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.info-item {
    display: flex;
    flex-direction: column;
}

.info-item.full-width {
    grid-column: 1 / -1;
}

.info-item label {
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    font-size: 14px;
}

.info-item p,
.info-item strong {
    margin: 0;
    color: #333;
    font-size: 15px;
}

.info-item a {
    color: #007bff;
    text-decoration: none;
}

.info-item a:hover {
    text-decoration: underline;
}

.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
}

.badge-info {
    background-color: #17a2b8;
    color: white;
}

.badge-primary {
    background-color: #007bff;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.status-update-form {
    max-width: 600px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    font-family: inherit;
    resize: vertical;
}

.form-control:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.form-actions {
    margin-top: 20px;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
}

.timeline {
    position: relative;
    padding-left: 0;
}

.timeline-item {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    position: relative;
}

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 19px;
    top: 40px;
    bottom: -20px;
    width: 2px;
    background-color: #e0e0e0;
}

.timeline-icon {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #f8f9fa;
    border: 2px solid #007bff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    z-index: 1;
}

.timeline-content {
    flex: 1;
    padding-top: 5px;
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
}

.timeline-header strong {
    color: #333;
    font-size: 16px;
}

.timeline-time {
    color: #666;
    font-size: 13px;
}

.timeline-notes {
    color: #555;
    font-size: 14px;
    padding: 8px 12px;
    background-color: #f8f9fa;
    border-radius: 4px;
    margin-top: 5px;
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>
{% endblock %}
", "driver/deliveries/view.twig", "C:\\wamp64\\www\\dms\\src\\Views\\driver\\deliveries\\view.twig");
    }
}
