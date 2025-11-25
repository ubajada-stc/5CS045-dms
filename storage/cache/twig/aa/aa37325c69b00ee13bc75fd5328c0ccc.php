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

/* driver/dashboard.twig */
class __TwigTemplate_98aea2b8d611d2c33f4935a39be107bb extends Template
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
        yield "Driver Dashboard - ";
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
    <h1>Driver Dashboard</h1>
    <div class=\"header-actions\">
        <a href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("availability"), "html", null, true);
        yield "\" class=\"btn btn-secondary\">Manage Availability</a>
    </div>
</div>

<!-- Driver Stats -->
<div class=\"stats-grid\">
    <div class=\"stat-card ready\">
        <div class=\"stat-icon\">📦</div>
        <div class=\"stat-content\">
            <h3>";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["readyToPickup"] ?? null)), "html", null, true);
        yield "</h3>
            <p>Ready to Pick Up</p>
        </div>
    </div>

    <div class=\"stat-card active\">
        <div class=\"stat-icon\">🚚</div>
        <div class=\"stat-content\">
            <h3>";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["inProgress"] ?? null)) + Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["readyToDeliver"] ?? null))), "html", null, true);
        yield "</h3>
            <p>In Progress</p>
        </div>
    </div>

    <div class=\"stat-card completed\">
        <div class=\"stat-icon\">✓</div>
        <div class=\"stat-content\">
            <h3>";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["completedToday"] ?? null)), "html", null, true);
        yield "</h3>
            <p>Completed Today</p>
        </div>
    </div>
</div>

<!-- Current Status -->
<div class=\"card\">
    <h2>Current Status</h2>
    <div class=\"status-container\">
        ";
        // line 44
        $context["badge"] = CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getAvailabilityBadge", [], "method", false, false, false, 44);
        // line 45
        yield "        <div class=\"status-item\">
            <label>Availability:</label>
            <span class=\"badge ";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["badge"] ?? null), "class", [], "any", false, false, false, 47), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["badge"] ?? null), "label", [], "any", false, false, false, 47), "html", null, true);
        yield "</span>
        </div>
        <div class=\"status-item\">
            <label>Vehicle:</label>
            <p>";
        // line 51
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehicleType", [], "method", true, true, false, 51) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehicleType", [], "method", false, false, false, 51)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehicleType", [], "method", false, false, false, 51), "html", null, true)) : ("Not set"));
        yield " - ";
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehiclePlate", [], "method", true, true, false, 51) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehiclePlate", [], "method", false, false, false, 51)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehiclePlate", [], "method", false, false, false, 51), "html", null, true)) : (""));
        yield "</p>
        </div>
    </div>
</div>

<!-- Ready to Pick Up -->
";
        // line 57
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["readyToPickup"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 58
            yield "<div class=\"card\">
    <h2>📦 Ready to Pick Up (";
            // line 59
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["readyToPickup"] ?? null)), "html", null, true);
            yield ")</h2>
    <div class=\"deliveries-list\">
        ";
            // line 61
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["readyToPickup"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["delivery"]) {
                // line 62
                yield "            <div class=\"delivery-card\">
                <div class=\"delivery-header\">
                    <strong>";
                // line 64
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getOrderNumber", [], "method", false, false, false, 64));
                yield "</strong>
                    <span class=\"badge badge-info\">Assigned</span>
                </div>
                <div class=\"delivery-details\">
                    <div class=\"delivery-row\">
                        <span class=\"label\">📍 Pickup:</span>
                        <span class=\"value\">";
                // line 70
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPickupAddress", [], "method", false, false, false, 70), 0, 50));
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPickupAddress", [], "method", false, false, false, 70)) > 50)) {
                    yield "...";
                }
                yield "</span>
                    </div>
                    <div class=\"delivery-row\">
                        <span class=\"label\">🚩 Delivery:</span>
                        <span class=\"value\">";
                // line 74
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getDeliveryAddress", [], "method", false, false, false, 74), 0, 50));
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getDeliveryAddress", [], "method", false, false, false, 74)) > 50)) {
                    yield "...";
                }
                yield "</span>
                    </div>
                    ";
                // line 76
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getScheduledPickupTime", [], "method", false, false, false, 76)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 77
                    yield "                    <div class=\"delivery-row\">
                        <span class=\"label\">🕐 Scheduled:</span>
                        <span class=\"value\">
                            ";
                    // line 80
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getScheduledPickupTime", [], "method", false, false, false, 80), "M d, Y g:i A"), "html", null, true);
                    yield "
                        </span>
                    </div>
                    ";
                }
                // line 84
                yield "                    ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPackageDescription", [], "method", false, false, false, 84)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 85
                    yield "                    <div class=\"delivery-row\">
                        <span class=\"label\">📦 Package:</span>
                        <span class=\"value\">";
                    // line 87
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPackageDescription", [], "method", false, false, false, 87), 0, 40));
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPackageDescription", [], "method", false, false, false, 87)) > 40)) {
                        yield "...";
                    }
                    yield "</span>
                    </div>
                    ";
                }
                // line 90
                yield "                </div>
                <div class=\"delivery-actions\">
                    <form method=\"POST\" action=\"";
                // line 92
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("deliveries/update-status/" . CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getGuid", [], "method", false, false, false, 92))), "html", null, true);
                yield "\" style=\"display: inline;\">
                        <input type=\"hidden\" name=\"status\" value=\"picked_up\">
                        <input type=\"hidden\" name=\"notes\" value=\"\">
                        <button type=\"submit\" class=\"btn btn-success\">✓ Mark as Picked Up</button>
                    </form>
                    <a href=\"";
                // line 97
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("deliveries/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getGuid", [], "method", false, false, false, 97))), "html", null, true);
                yield "\" class=\"btn btn-secondary\">View Details</a>
                </div>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['delivery'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 101
            yield "    </div>
</div>
";
        }
        // line 104
        yield "
<!-- In Progress (Picked Up) -->
";
        // line 106
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["inProgress"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 107
            yield "<div class=\"card\">
    <h2>📦 Picked Up - Ready for Transit (";
            // line 108
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["inProgress"] ?? null)), "html", null, true);
            yield ")</h2>
    <div class=\"deliveries-list\">
        ";
            // line 110
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["inProgress"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["delivery"]) {
                // line 111
                yield "            <div class=\"delivery-card\">
                <div class=\"delivery-header\">
                    <strong>";
                // line 113
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getOrderNumber", [], "method", false, false, false, 113));
                yield "</strong>
                    <span class=\"badge badge-primary\">Picked Up</span>
                </div>
                <div class=\"delivery-details\">
                    <div class=\"delivery-row\">
                        <span class=\"label\">📍 Pickup:</span>
                        <span class=\"value\">";
                // line 119
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPickupAddress", [], "method", false, false, false, 119), 0, 50));
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPickupAddress", [], "method", false, false, false, 119)) > 50)) {
                    yield "...";
                }
                yield "</span>
                    </div>
                    <div class=\"delivery-row\">
                        <span class=\"label\">🚩 Delivery:</span>
                        <span class=\"value\">";
                // line 123
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getDeliveryAddress", [], "method", false, false, false, 123), 0, 50));
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getDeliveryAddress", [], "method", false, false, false, 123)) > 50)) {
                    yield "...";
                }
                yield "</span>
                    </div>
                    ";
                // line 125
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPackageDescription", [], "method", false, false, false, 125)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 126
                    yield "                    <div class=\"delivery-row\">
                        <span class=\"label\">📦 Package:</span>
                        <span class=\"value\">";
                    // line 128
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPackageDescription", [], "method", false, false, false, 128), 0, 40));
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPackageDescription", [], "method", false, false, false, 128)) > 40)) {
                        yield "...";
                    }
                    yield "</span>
                    </div>
                    ";
                }
                // line 131
                yield "                </div>
                <div class=\"delivery-actions\">
                    <form method=\"POST\" action=\"";
                // line 133
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("deliveries/update-status/" . CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getGuid", [], "method", false, false, false, 133))), "html", null, true);
                yield "\" style=\"display: inline;\">
                        <input type=\"hidden\" name=\"status\" value=\"in_transit\">
                        <input type=\"hidden\" name=\"notes\" value=\"\">
                        <button type=\"submit\" class=\"btn btn-warning\">🚚 Mark as In Transit</button>
                    </form>
                    <a href=\"";
                // line 138
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("deliveries/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getGuid", [], "method", false, false, false, 138))), "html", null, true);
                yield "\" class=\"btn btn-secondary\">View Details</a>
                </div>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['delivery'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 142
            yield "    </div>
</div>
";
        }
        // line 145
        yield "
<!-- Ready to Deliver (In Transit) -->
";
        // line 147
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["readyToDeliver"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 148
            yield "<div class=\"card\">
    <h2>🚚 In Transit - Ready to Deliver (";
            // line 149
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["readyToDeliver"] ?? null)), "html", null, true);
            yield ")</h2>
    <div class=\"deliveries-list\">
        ";
            // line 151
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["readyToDeliver"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["delivery"]) {
                // line 152
                yield "            <div class=\"delivery-card\">
                <div class=\"delivery-header\">
                    <strong>";
                // line 154
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getOrderNumber", [], "method", false, false, false, 154));
                yield "</strong>
                    <span class=\"badge badge-warning\">In Transit</span>
                </div>
                <div class=\"delivery-details\">
                    <div class=\"delivery-row\">
                        <span class=\"label\">🚩 Delivery:</span>
                        <span class=\"value\">";
                // line 160
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getDeliveryAddress", [], "method", false, false, false, 160), 0, 50));
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getDeliveryAddress", [], "method", false, false, false, 160)) > 50)) {
                    yield "...";
                }
                yield "</span>
                    </div>
                    <div class=\"delivery-row\">
                        <span class=\"label\">📞 Contact:</span>
                        <span class=\"value\">";
                // line 164
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getDeliveryContactName", [], "method", false, false, false, 164));
                yield " - ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getDeliveryContactPhone", [], "method", false, false, false, 164));
                yield "</span>
                    </div>
                    ";
                // line 166
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPackageDescription", [], "method", false, false, false, 166)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 167
                    yield "                    <div class=\"delivery-row\">
                        <span class=\"label\">📦 Package:</span>
                        <span class=\"value\">";
                    // line 169
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPackageDescription", [], "method", false, false, false, 169), 0, 40));
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getPackageDescription", [], "method", false, false, false, 169)) > 40)) {
                        yield "...";
                    }
                    yield "</span>
                    </div>
                    ";
                }
                // line 172
                yield "                    ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getSpecialInstructions", [], "method", false, false, false, 172)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 173
                    yield "                    <div class=\"delivery-row special\">
                        <span class=\"label\">⚠️ Special:</span>
                        <span class=\"value\">";
                    // line 175
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getSpecialInstructions", [], "method", false, false, false, 175), 0, 60));
                    if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getSpecialInstructions", [], "method", false, false, false, 175)) > 60)) {
                        yield "...";
                    }
                    yield "</span>
                    </div>
                    ";
                }
                // line 178
                yield "                </div>
                <div class=\"delivery-actions\">
                    <form method=\"POST\" action=\"";
                // line 180
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("deliveries/update-status/" . CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getGuid", [], "method", false, false, false, 180))), "html", null, true);
                yield "\" style=\"display: inline;\">
                        <input type=\"hidden\" name=\"status\" value=\"delivered\">
                        <input type=\"hidden\" name=\"notes\" value=\"\">
                        <button type=\"submit\" class=\"btn btn-success\">✓ Mark as Delivered</button>
                    </form>
                    <a href=\"";
                // line 185
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("deliveries/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getGuid", [], "method", false, false, false, 185))), "html", null, true);
                yield "\" class=\"btn btn-secondary\">View Details</a>
                </div>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['delivery'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 189
            yield "    </div>
</div>
";
        }
        // line 192
        yield "
<!-- Completed Today -->
";
        // line 194
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["completedToday"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 195
            yield "<div class=\"card\">
    <h2>✅ Completed Today (";
            // line 196
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["completedToday"] ?? null)), "html", null, true);
            yield ")</h2>
    <div class=\"deliveries-list\">
        ";
            // line 198
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["completedToday"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["delivery"]) {
                // line 199
                yield "            <div class=\"delivery-card completed\">
                <div class=\"delivery-header\">
                    <strong>";
                // line 201
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getOrderNumber", [], "method", false, false, false, 201));
                yield "</strong>
                    <span class=\"badge badge-success\">Delivered</span>
                </div>
                <div class=\"delivery-details\">
                    <div class=\"delivery-row\">
                        <span class=\"label\">🚩 Delivered to:</span>
                        <span class=\"value\">";
                // line 207
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getDeliveryAddress", [], "method", false, false, false, 207), 0, 50));
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getDeliveryAddress", [], "method", false, false, false, 207)) > 50)) {
                    yield "...";
                }
                yield "</span>
                    </div>
                    <div class=\"delivery-row\">
                        <span class=\"label\">🕐 Completed:</span>
                        <span class=\"value\">
                            ";
                // line 212
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_datetime')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getUpdatedAt", [], "method", false, false, false, 212), "g:i A"), "html", null, true);
                yield "
                        </span>
                    </div>
                </div>
                <div class=\"delivery-actions\">
                    <a href=\"";
                // line 217
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("deliveries/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["delivery"], "getGuid", [], "method", false, false, false, 217))), "html", null, true);
                yield "\" class=\"btn btn-secondary\">View Details</a>
                </div>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['delivery'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 221
            yield "    </div>
</div>
";
        }
        // line 224
        yield "
<!-- No Deliveries -->
";
        // line 226
        if ((((Twig\Extension\CoreExtension::testEmpty(($context["readyToPickup"] ?? null)) && Twig\Extension\CoreExtension::testEmpty(($context["inProgress"] ?? null))) && Twig\Extension\CoreExtension::testEmpty(($context["readyToDeliver"] ?? null))) && Twig\Extension\CoreExtension::testEmpty(($context["completedToday"] ?? null)))) {
            // line 227
            yield "<div class=\"card\">
    <div class=\"empty-state\">
        <h3>No Deliveries Assigned</h3>
        <p>You don't have any deliveries at the moment.</p>
        <p>Make sure your availability is set to \"Available\" to receive new assignments.</p>
        <a href=\"";
            // line 232
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("availability"), "html", null, true);
            yield "\" class=\"btn btn-primary mt-2\">Update Availability</a>
    </div>
</div>
";
        }
        yield from [];
    }

    // line 238
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 239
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

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
}

.stat-card.ready .stat-icon {
    background: #cfe2ff;
}

.stat-card.active .stat-icon {
    background: #fff3cd;
}

.stat-card.completed .stat-icon {
    background: #d4edda;
}

.stat-content h3 {
    margin: 0 0 5px 0;
    font-size: 32px;
    color: #333;
}

.stat-content p {
    margin: 0;
    color: #666;
    font-size: 14px;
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
}

.status-container {
    display: grid;
    gap: 15px;
    margin-top: 15px;
}

.status-item {
    padding-bottom: 10px;
    border-bottom: 1px solid #e0e0e0;
}

.status-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.status-item label {
    display: block;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
}

.status-item p {
    margin: 0;
    color: #333;
}

.deliveries-list {
    display: grid;
    gap: 15px;
    margin-top: 20px;
}

.delivery-card {
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px;
    transition: box-shadow 0.2s;
}

.delivery-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.delivery-card.completed {
    opacity: 0.8;
    background: #f0f9f4;
    border-color: #c3e6cb;
}

.delivery-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e0e0e0;
}

.delivery-header strong {
    font-size: 16px;
    color: #333;
}

.delivery-details {
    margin-bottom: 15px;
}

.delivery-row {
    display: flex;
    gap: 10px;
    margin-bottom: 8px;
    font-size: 14px;
}

.delivery-row .label {
    color: #666;
    font-weight: 600;
    min-width: 90px;
    flex-shrink: 0;
}

.delivery-row .value {
    color: #333;
    flex: 1;
}

.delivery-row.special {
    background: #fff3cd;
    padding: 8px;
    border-radius: 4px;
    margin-top: 5px;
}

.delivery-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.delivery-actions form {
    flex: 1;
    min-width: 180px;
}

.delivery-actions .btn {
    width: 100%;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state h3 {
    margin-top: 0;
    color: #333;
    font-size: 22px;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 10px;
    font-size: 15px;
}

.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.badge-primary {
    background-color: #007bff;
    color: white;
}

.badge-info {
    background-color: #17a2b8;
    color: white;
}

.mt-2 {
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
    text-align: center;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-success {
    background-color: #28a745;
    color: white;
}

.btn-success:hover {
    background-color: #218838;
}

.btn-warning {
    background-color: #ffc107;
    color: #000;
}

.btn-warning:hover {
    background-color: #e0a800;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 13px;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .delivery-actions {
        flex-direction: column;
    }

    .delivery-actions form {
        width: 100%;
    }

    .delivery-row {
        flex-direction: column;
        gap: 5px;
    }

    .delivery-row .label {
        min-width: auto;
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
        return "driver/dashboard.twig";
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
        return array (  544 => 239,  537 => 238,  527 => 232,  520 => 227,  518 => 226,  514 => 224,  509 => 221,  499 => 217,  491 => 212,  480 => 207,  471 => 201,  467 => 199,  463 => 198,  458 => 196,  455 => 195,  453 => 194,  449 => 192,  444 => 189,  434 => 185,  426 => 180,  422 => 178,  413 => 175,  409 => 173,  406 => 172,  397 => 169,  393 => 167,  391 => 166,  384 => 164,  374 => 160,  365 => 154,  361 => 152,  357 => 151,  352 => 149,  349 => 148,  347 => 147,  343 => 145,  338 => 142,  328 => 138,  320 => 133,  316 => 131,  307 => 128,  303 => 126,  301 => 125,  293 => 123,  283 => 119,  274 => 113,  270 => 111,  266 => 110,  261 => 108,  258 => 107,  256 => 106,  252 => 104,  247 => 101,  237 => 97,  229 => 92,  225 => 90,  216 => 87,  212 => 85,  209 => 84,  202 => 80,  197 => 77,  195 => 76,  187 => 74,  177 => 70,  168 => 64,  164 => 62,  160 => 61,  155 => 59,  152 => 58,  150 => 57,  139 => 51,  130 => 47,  126 => 45,  124 => 44,  111 => 34,  100 => 26,  89 => 18,  77 => 9,  72 => 6,  65 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}Driver Dashboard - {{ app_name }}{% endblock %}

{% block content %}
<div class=\"page-header\">
    <h1>Driver Dashboard</h1>
    <div class=\"header-actions\">
        <a href=\"{{ url('availability') }}\" class=\"btn btn-secondary\">Manage Availability</a>
    </div>
</div>

<!-- Driver Stats -->
<div class=\"stats-grid\">
    <div class=\"stat-card ready\">
        <div class=\"stat-icon\">📦</div>
        <div class=\"stat-content\">
            <h3>{{ readyToPickup|length }}</h3>
            <p>Ready to Pick Up</p>
        </div>
    </div>

    <div class=\"stat-card active\">
        <div class=\"stat-icon\">🚚</div>
        <div class=\"stat-content\">
            <h3>{{ (inProgress|length) + (readyToDeliver|length) }}</h3>
            <p>In Progress</p>
        </div>
    </div>

    <div class=\"stat-card completed\">
        <div class=\"stat-icon\">✓</div>
        <div class=\"stat-content\">
            <h3>{{ completedToday|length }}</h3>
            <p>Completed Today</p>
        </div>
    </div>
</div>

<!-- Current Status -->
<div class=\"card\">
    <h2>Current Status</h2>
    <div class=\"status-container\">
        {% set badge = driver.getAvailabilityBadge() %}
        <div class=\"status-item\">
            <label>Availability:</label>
            <span class=\"badge {{ badge.class }}\">{{ badge.label }}</span>
        </div>
        <div class=\"status-item\">
            <label>Vehicle:</label>
            <p>{{ driver.getVehicleType() ?? 'Not set' }} - {{ driver.getVehiclePlate() ?? '' }}</p>
        </div>
    </div>
</div>

<!-- Ready to Pick Up -->
{% if readyToPickup is not empty %}
<div class=\"card\">
    <h2>📦 Ready to Pick Up ({{ readyToPickup|length }})</h2>
    <div class=\"deliveries-list\">
        {% for delivery in readyToPickup %}
            <div class=\"delivery-card\">
                <div class=\"delivery-header\">
                    <strong>{{ delivery.getOrderNumber()|e }}</strong>
                    <span class=\"badge badge-info\">Assigned</span>
                </div>
                <div class=\"delivery-details\">
                    <div class=\"delivery-row\">
                        <span class=\"label\">📍 Pickup:</span>
                        <span class=\"value\">{{ delivery.getPickupAddress()|slice(0, 50)|e }}{% if delivery.getPickupAddress()|length > 50 %}...{% endif %}</span>
                    </div>
                    <div class=\"delivery-row\">
                        <span class=\"label\">🚩 Delivery:</span>
                        <span class=\"value\">{{ delivery.getDeliveryAddress()|slice(0, 50)|e }}{% if delivery.getDeliveryAddress()|length > 50 %}...{% endif %}</span>
                    </div>
                    {% if delivery.getScheduledPickupTime() %}
                    <div class=\"delivery-row\">
                        <span class=\"label\">🕐 Scheduled:</span>
                        <span class=\"value\">
                            {{ delivery.getScheduledPickupTime()|format_datetime('M d, Y g:i A') }}
                        </span>
                    </div>
                    {% endif %}
                    {% if delivery.getPackageDescription() %}
                    <div class=\"delivery-row\">
                        <span class=\"label\">📦 Package:</span>
                        <span class=\"value\">{{ delivery.getPackageDescription()|slice(0, 40)|e }}{% if delivery.getPackageDescription()|length > 40 %}...{% endif %}</span>
                    </div>
                    {% endif %}
                </div>
                <div class=\"delivery-actions\">
                    <form method=\"POST\" action=\"{{ url('deliveries/update-status/' ~ delivery.getGuid()) }}\" style=\"display: inline;\">
                        <input type=\"hidden\" name=\"status\" value=\"picked_up\">
                        <input type=\"hidden\" name=\"notes\" value=\"\">
                        <button type=\"submit\" class=\"btn btn-success\">✓ Mark as Picked Up</button>
                    </form>
                    <a href=\"{{ url('deliveries/view/' ~ delivery.getGuid()) }}\" class=\"btn btn-secondary\">View Details</a>
                </div>
            </div>
        {% endfor %}
    </div>
</div>
{% endif %}

<!-- In Progress (Picked Up) -->
{% if inProgress is not empty %}
<div class=\"card\">
    <h2>📦 Picked Up - Ready for Transit ({{ inProgress|length }})</h2>
    <div class=\"deliveries-list\">
        {% for delivery in inProgress %}
            <div class=\"delivery-card\">
                <div class=\"delivery-header\">
                    <strong>{{ delivery.getOrderNumber()|e }}</strong>
                    <span class=\"badge badge-primary\">Picked Up</span>
                </div>
                <div class=\"delivery-details\">
                    <div class=\"delivery-row\">
                        <span class=\"label\">📍 Pickup:</span>
                        <span class=\"value\">{{ delivery.getPickupAddress()|slice(0, 50)|e }}{% if delivery.getPickupAddress()|length > 50 %}...{% endif %}</span>
                    </div>
                    <div class=\"delivery-row\">
                        <span class=\"label\">🚩 Delivery:</span>
                        <span class=\"value\">{{ delivery.getDeliveryAddress()|slice(0, 50)|e }}{% if delivery.getDeliveryAddress()|length > 50 %}...{% endif %}</span>
                    </div>
                    {% if delivery.getPackageDescription() %}
                    <div class=\"delivery-row\">
                        <span class=\"label\">📦 Package:</span>
                        <span class=\"value\">{{ delivery.getPackageDescription()|slice(0, 40)|e }}{% if delivery.getPackageDescription()|length > 40 %}...{% endif %}</span>
                    </div>
                    {% endif %}
                </div>
                <div class=\"delivery-actions\">
                    <form method=\"POST\" action=\"{{ url('deliveries/update-status/' ~ delivery.getGuid()) }}\" style=\"display: inline;\">
                        <input type=\"hidden\" name=\"status\" value=\"in_transit\">
                        <input type=\"hidden\" name=\"notes\" value=\"\">
                        <button type=\"submit\" class=\"btn btn-warning\">🚚 Mark as In Transit</button>
                    </form>
                    <a href=\"{{ url('deliveries/view/' ~ delivery.getGuid()) }}\" class=\"btn btn-secondary\">View Details</a>
                </div>
            </div>
        {% endfor %}
    </div>
</div>
{% endif %}

<!-- Ready to Deliver (In Transit) -->
{% if readyToDeliver is not empty %}
<div class=\"card\">
    <h2>🚚 In Transit - Ready to Deliver ({{ readyToDeliver|length }})</h2>
    <div class=\"deliveries-list\">
        {% for delivery in readyToDeliver %}
            <div class=\"delivery-card\">
                <div class=\"delivery-header\">
                    <strong>{{ delivery.getOrderNumber()|e }}</strong>
                    <span class=\"badge badge-warning\">In Transit</span>
                </div>
                <div class=\"delivery-details\">
                    <div class=\"delivery-row\">
                        <span class=\"label\">🚩 Delivery:</span>
                        <span class=\"value\">{{ delivery.getDeliveryAddress()|slice(0, 50)|e }}{% if delivery.getDeliveryAddress()|length > 50 %}...{% endif %}</span>
                    </div>
                    <div class=\"delivery-row\">
                        <span class=\"label\">📞 Contact:</span>
                        <span class=\"value\">{{ delivery.getDeliveryContactName()|e }} - {{ delivery.getDeliveryContactPhone()|e }}</span>
                    </div>
                    {% if delivery.getPackageDescription() %}
                    <div class=\"delivery-row\">
                        <span class=\"label\">📦 Package:</span>
                        <span class=\"value\">{{ delivery.getPackageDescription()|slice(0, 40)|e }}{% if delivery.getPackageDescription()|length > 40 %}...{% endif %}</span>
                    </div>
                    {% endif %}
                    {% if delivery.getSpecialInstructions() %}
                    <div class=\"delivery-row special\">
                        <span class=\"label\">⚠️ Special:</span>
                        <span class=\"value\">{{ delivery.getSpecialInstructions()|slice(0, 60)|e }}{% if delivery.getSpecialInstructions()|length > 60 %}...{% endif %}</span>
                    </div>
                    {% endif %}
                </div>
                <div class=\"delivery-actions\">
                    <form method=\"POST\" action=\"{{ url('deliveries/update-status/' ~ delivery.getGuid()) }}\" style=\"display: inline;\">
                        <input type=\"hidden\" name=\"status\" value=\"delivered\">
                        <input type=\"hidden\" name=\"notes\" value=\"\">
                        <button type=\"submit\" class=\"btn btn-success\">✓ Mark as Delivered</button>
                    </form>
                    <a href=\"{{ url('deliveries/view/' ~ delivery.getGuid()) }}\" class=\"btn btn-secondary\">View Details</a>
                </div>
            </div>
        {% endfor %}
    </div>
</div>
{% endif %}

<!-- Completed Today -->
{% if completedToday is not empty %}
<div class=\"card\">
    <h2>✅ Completed Today ({{ completedToday|length }})</h2>
    <div class=\"deliveries-list\">
        {% for delivery in completedToday %}
            <div class=\"delivery-card completed\">
                <div class=\"delivery-header\">
                    <strong>{{ delivery.getOrderNumber()|e }}</strong>
                    <span class=\"badge badge-success\">Delivered</span>
                </div>
                <div class=\"delivery-details\">
                    <div class=\"delivery-row\">
                        <span class=\"label\">🚩 Delivered to:</span>
                        <span class=\"value\">{{ delivery.getDeliveryAddress()|slice(0, 50)|e }}{% if delivery.getDeliveryAddress()|length > 50 %}...{% endif %}</span>
                    </div>
                    <div class=\"delivery-row\">
                        <span class=\"label\">🕐 Completed:</span>
                        <span class=\"value\">
                            {{ delivery.getUpdatedAt()|format_datetime('g:i A') }}
                        </span>
                    </div>
                </div>
                <div class=\"delivery-actions\">
                    <a href=\"{{ url('deliveries/view/' ~ delivery.getGuid()) }}\" class=\"btn btn-secondary\">View Details</a>
                </div>
            </div>
        {% endfor %}
    </div>
</div>
{% endif %}

<!-- No Deliveries -->
{% if readyToPickup is empty and inProgress is empty and readyToDeliver is empty and completedToday is empty %}
<div class=\"card\">
    <div class=\"empty-state\">
        <h3>No Deliveries Assigned</h3>
        <p>You don't have any deliveries at the moment.</p>
        <p>Make sure your availability is set to \"Available\" to receive new assignments.</p>
        <a href=\"{{ url('availability') }}\" class=\"btn btn-primary mt-2\">Update Availability</a>
    </div>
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

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
}

.stat-card.ready .stat-icon {
    background: #cfe2ff;
}

.stat-card.active .stat-icon {
    background: #fff3cd;
}

.stat-card.completed .stat-icon {
    background: #d4edda;
}

.stat-content h3 {
    margin: 0 0 5px 0;
    font-size: 32px;
    color: #333;
}

.stat-content p {
    margin: 0;
    color: #666;
    font-size: 14px;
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
}

.status-container {
    display: grid;
    gap: 15px;
    margin-top: 15px;
}

.status-item {
    padding-bottom: 10px;
    border-bottom: 1px solid #e0e0e0;
}

.status-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.status-item label {
    display: block;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
}

.status-item p {
    margin: 0;
    color: #333;
}

.deliveries-list {
    display: grid;
    gap: 15px;
    margin-top: 20px;
}

.delivery-card {
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px;
    transition: box-shadow 0.2s;
}

.delivery-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.delivery-card.completed {
    opacity: 0.8;
    background: #f0f9f4;
    border-color: #c3e6cb;
}

.delivery-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e0e0e0;
}

.delivery-header strong {
    font-size: 16px;
    color: #333;
}

.delivery-details {
    margin-bottom: 15px;
}

.delivery-row {
    display: flex;
    gap: 10px;
    margin-bottom: 8px;
    font-size: 14px;
}

.delivery-row .label {
    color: #666;
    font-weight: 600;
    min-width: 90px;
    flex-shrink: 0;
}

.delivery-row .value {
    color: #333;
    flex: 1;
}

.delivery-row.special {
    background: #fff3cd;
    padding: 8px;
    border-radius: 4px;
    margin-top: 5px;
}

.delivery-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.delivery-actions form {
    flex: 1;
    min-width: 180px;
}

.delivery-actions .btn {
    width: 100%;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state h3 {
    margin-top: 0;
    color: #333;
    font-size: 22px;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 10px;
    font-size: 15px;
}

.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.badge-primary {
    background-color: #007bff;
    color: white;
}

.badge-info {
    background-color: #17a2b8;
    color: white;
}

.mt-2 {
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
    text-align: center;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-success {
    background-color: #28a745;
    color: white;
}

.btn-success:hover {
    background-color: #218838;
}

.btn-warning {
    background-color: #ffc107;
    color: #000;
}

.btn-warning:hover {
    background-color: #e0a800;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 13px;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .delivery-actions {
        flex-direction: column;
    }

    .delivery-actions form {
        width: 100%;
    }

    .delivery-row {
        flex-direction: column;
        gap: 5px;
    }

    .delivery-row .label {
        min-width: auto;
    }
}
</style>
{% endblock %}
", "driver/dashboard.twig", "C:\\wamp64\\www\\dms\\src\\Views\\driver\\dashboard.twig");
    }
}
