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

/* router/detailPost.html.twig */
class __TwigTemplate_2bbf056accc08bc479b0aed31d7defcb extends Template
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
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "router/detailPost.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Post Details";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield from $this->load("barNav.html.twig", 6)->unwrap()->yield($context);
        // line 7
        yield "

";
        // line 9
        $context["has_voted"] = false;
        // line 10
        if ((($tmp = (isset($context["user_connected"]) || array_key_exists("user_connected", $context) ? $context["user_connected"] : (function () { throw new RuntimeError('Variable "user_connected" does not exist.', 10, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 11
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 11, $this->source); })()), "votes", [], "any", false, false, false, 11));
            foreach ($context['_seq'] as $context["_key"] => $context["vote"]) {
                // line 12
                yield "        ";
                if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["vote"], "user", [], "any", false, false, false, 12), "id", [], "any", false, false, false, 12) == CoreExtension::getAttribute($this->env, $this->source, (isset($context["user_connected"]) || array_key_exists("user_connected", $context) ? $context["user_connected"] : (function () { throw new RuntimeError('Variable "user_connected" does not exist.', 12, $this->source); })()), "id", [], "any", false, false, false, 12))) {
                    // line 13
                    yield "            ";
                    $context["has_voted"] = true;
                    // line 14
                    yield "        ";
                }
                // line 15
                yield "    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['vote'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
        }
        // line 17
        yield "
<div class=\"post-details-container\">
    <h2>";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 19, $this->source); })()), "title", [], "any", false, false, false, 19), "html", null, true);
        yield "</h2>
    <p>";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 20, $this->source); })()), "content", [], "any", false, false, false, 20), "html", null, true);
        yield "</p>
    <div class=\"post-meta\">
        <p class=\"post-author\"><strong>Author:</strong> ";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 22, $this->source); })()), "author", [], "any", false, false, false, 22), "username", [], "any", false, false, false, 22), "html", null, true);
        yield "</p>
        <p class=\"date\"><strong>Created At:</strong> ";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 23, $this->source); })()), "created", [], "any", false, false, false, 23), "Y-m-d H:i"), "html", null, true);
        yield "</p>
    </div>
    ";
        // line 25
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 25, $this->source); })()), "editedAt", [], "any", false, false, false, 25)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 26
            yield "    <div class=\"post-meta\">
        <p class=\"post-author\"><strong>Edited By:</strong> ";
            // line 27
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 27, $this->source); })()), "editedBy", [], "any", false, false, false, 27), "html", null, true);
            yield "</p>
        <p class=\"date\"><strong>Edited At:</strong> ";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 28, $this->source); })()), "editedAt", [], "any", false, false, false, 28), "Y-m-d H:i"), "html", null, true);
            yield "</p>
    </div>
    ";
        }
        // line 31
        yield "    <div class=\"vote-section\">
";
        // line 32
        if ((( !(isset($context["has_voted"]) || array_key_exists("has_voted", $context) ? $context["has_voted"] : (function () { throw new RuntimeError('Variable "has_voted" does not exist.', 32, $this->source); })()) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["user_connected"]) || array_key_exists("user_connected", $context) ? $context["user_connected"] : (function () { throw new RuntimeError('Variable "user_connected" does not exist.', 32, $this->source); })()), "reputation", [], "any", false, false, false, 32) >= 3)) || (CoreExtension::getAttribute($this->env, $this->source, (isset($context["user_connected"]) || array_key_exists("user_connected", $context) ? $context["user_connected"] : (function () { throw new RuntimeError('Variable "user_connected" does not exist.', 32, $this->source); })()), "isAdmin", [], "any", false, false, false, 32) &&  !(isset($context["has_voted"]) || array_key_exists("has_voted", $context) ? $context["has_voted"] : (function () { throw new RuntimeError('Variable "has_voted" does not exist.', 32, $this->source); })())))) {
            // line 33
            yield "    <h3>Vote on this post</h3>
    <form action=\"";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_vote", ["postId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 34, $this->source); })()), "id", [], "any", false, false, false, 34)]), "html", null, true);
            yield "\" method=\"post\">
        <button type=\"submit\" name=\"type\" value=\"like\" class=\"btn btn-success\"><img src=\"";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/like.svg"), "html", null, true);
            yield "\" alt=\"Like\" width=\"20\" height=\"20\"></button>
        ";
            // line 36
            if (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["user_connected"]) || array_key_exists("user_connected", $context) ? $context["user_connected"] : (function () { throw new RuntimeError('Variable "user_connected" does not exist.', 36, $this->source); })()), "reputation", [], "any", false, false, false, 36) >= 6) || CoreExtension::getAttribute($this->env, $this->source, (isset($context["user_connected"]) || array_key_exists("user_connected", $context) ? $context["user_connected"] : (function () { throw new RuntimeError('Variable "user_connected" does not exist.', 36, $this->source); })()), "isAdmin", [], "any", false, false, false, 36))) {
                // line 37
                yield "        <button type=\"submit\" name=\"type\" value=\"dislike\" class=\"btn btn-danger\"><img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/dislike.svg"), "html", null, true);
                yield "\" alt=\"Dislike\" width=\"20\" height=\"20\"></button>
        ";
            }
            // line 39
            yield "    </form>
    </div>
";
        } elseif ((($tmp =  !        // line 41
(isset($context["has_voted"]) || array_key_exists("has_voted", $context) ? $context["has_voted"] : (function () { throw new RuntimeError('Variable "has_voted" does not exist.', 41, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 42
            yield "    <p>You need at least 3 reputation points to vote on this post.</p>
";
        } else {
            // line 44
            yield "    <p>You have already voted on this post.</p>
";
        }
        // line 46
        if (((isset($context["user_connected"]) || array_key_exists("user_connected", $context) ? $context["user_connected"] : (function () { throw new RuntimeError('Variable "user_connected" does not exist.', 46, $this->source); })()) && (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["user_connected"]) || array_key_exists("user_connected", $context) ? $context["user_connected"] : (function () { throw new RuntimeError('Variable "user_connected" does not exist.', 46, $this->source); })()), "id", [], "any", false, false, false, 46) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 46, $this->source); })()), "author", [], "any", false, false, false, 46), "id", [], "any", false, false, false, 46)) || (CoreExtension::getAttribute($this->env, $this->source, (isset($context["user_connected"]) || array_key_exists("user_connected", $context) ? $context["user_connected"] : (function () { throw new RuntimeError('Variable "user_connected" does not exist.', 46, $this->source); })()), "reputation", [], "any", false, false, false, 46) >= 9)) || CoreExtension::getAttribute($this->env, $this->source, (isset($context["user_connected"]) || array_key_exists("user_connected", $context) ? $context["user_connected"] : (function () { throw new RuntimeError('Variable "user_connected" does not exist.', 46, $this->source); })()), "isAdmin", [], "any", false, false, false, 46)))) {
            // line 47
            yield "    <button class= \"btn btn-primary\" onclick=openEditForm()>
        Edit Post
    </button>
";
        }
        // line 51
        yield "</div>
";
        // line 52
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 52, $this->source); })()), "flashes", ["ERROR"], "method", false, false, false, 52));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 53
            yield "    <div class=\"error-message\">
        <p style=\"color: red;\">";
            // line 54
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</p>
    </div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 57
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 57, $this->source); })()), "flashes", ["SUCCESS"], "method", false, false, false, 57));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 58
            yield "        <div class=\"success-message\">
            <p style=\"color: green;\">";
            // line 59
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</p>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 62
        yield "


    <form id=\"edit-post-form\" action=\"";
        // line 65
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_update_post", ["postId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 65, $this->source); })()), "id", [], "any", false, false, false, 65)]), "html", null, true);
        yield "\" method=\"post\">
        <h2>Edit Post</h2>
        <label for=\"title\">Title:</label>
        <input type=\"text\" id=\"title\" name=\"title\" value=\"";
        // line 68
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 68, $this->source); })()), "title", [], "any", false, false, false, 68), "html", null, true);
        yield "\" required>
        <label for=\"content\">Content:</label>
        <textarea id=\"content\" name=\"content\" cols=\"30\" rows=\"10\" required>";
        // line 70
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["post"]) || array_key_exists("post", $context) ? $context["post"] : (function () { throw new RuntimeError('Variable "post" does not exist.', 70, $this->source); })()), "content", [], "any", false, false, false, 70), "html", null, true);
        yield "</textarea>
        <div class=\"edit-form-buttons\">
            <button type=\"submit\" class=\"btn btn-success\">Save Changes</button>
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"closeEditForm()\">Cancel</button>
        </div>
    </form>

    <script>
        function openEditForm() {
            document.getElementById('edit-post-form').style.display = 'block';
        }

        function closeEditForm() {
            document.getElementById('edit-post-form').style.display = 'none';
        }
    </script>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "router/detailPost.html.twig";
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
        return array (  250 => 70,  245 => 68,  239 => 65,  234 => 62,  225 => 59,  222 => 58,  218 => 57,  209 => 54,  206 => 53,  202 => 52,  199 => 51,  193 => 47,  191 => 46,  187 => 44,  183 => 42,  181 => 41,  177 => 39,  171 => 37,  169 => 36,  165 => 35,  161 => 34,  158 => 33,  156 => 32,  153 => 31,  147 => 28,  143 => 27,  140 => 26,  138 => 25,  133 => 23,  129 => 22,  124 => 20,  120 => 19,  116 => 17,  109 => 15,  106 => 14,  103 => 13,  100 => 12,  95 => 11,  93 => 10,  91 => 9,  87 => 7,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Post Details{% endblock %}

{% block body %}
{% include 'barNav.html.twig' %}


{% set  has_voted = false %}
{% if user_connected %}
    {% for vote in post.votes %}
        {% if vote.user.id == user_connected.id %}
            {% set has_voted = true %}
        {% endif %}
    {% endfor %}
{% endif %}

<div class=\"post-details-container\">
    <h2>{{ post.title }}</h2>
    <p>{{ post.content }}</p>
    <div class=\"post-meta\">
        <p class=\"post-author\"><strong>Author:</strong> {{ post.author.username }}</p>
        <p class=\"date\"><strong>Created At:</strong> {{ post.created|date('Y-m-d H:i') }}</p>
    </div>
    {% if post.editedAt %}
    <div class=\"post-meta\">
        <p class=\"post-author\"><strong>Edited By:</strong> {{ post.editedBy }}</p>
        <p class=\"date\"><strong>Edited At:</strong> {{ post.editedAt|date('Y-m-d H:i') }}</p>
    </div>
    {% endif %}
    <div class=\"vote-section\">
{% if (not has_voted and (user_connected.reputation >= 3)) or (user_connected.isAdmin and not has_voted) %}
    <h3>Vote on this post</h3>
    <form action=\"{{ path('app_vote', {'postId': post.id}) }}\" method=\"post\">
        <button type=\"submit\" name=\"type\" value=\"like\" class=\"btn btn-success\"><img src=\"{{asset('img/like.svg')}}\" alt=\"Like\" width=\"20\" height=\"20\"></button>
        {% if user_connected.reputation >= 6 or user_connected.isAdmin %}
        <button type=\"submit\" name=\"type\" value=\"dislike\" class=\"btn btn-danger\"><img src=\"{{asset('img/dislike.svg')}}\" alt=\"Dislike\" width=\"20\" height=\"20\"></button>
        {% endif %}
    </form>
    </div>
{% elseif not has_voted %}
    <p>You need at least 3 reputation points to vote on this post.</p>
{% else %}
    <p>You have already voted on this post.</p>
{% endif %}
{% if user_connected and (user_connected.id == post.author.id or user_connected.reputation >= 9 or user_connected.isAdmin) %}
    <button class= \"btn btn-primary\" onclick=openEditForm()>
        Edit Post
    </button>
{% endif %}
</div>
{% for message in app.flashes('ERROR') %}
    <div class=\"error-message\">
        <p style=\"color: red;\">{{ message }}</p>
    </div>
{% endfor %}
{% for message in app.flashes('SUCCESS') %}
        <div class=\"success-message\">
            <p style=\"color: green;\">{{ message }}</p>
        </div>
    {% endfor %}



    <form id=\"edit-post-form\" action=\"{{ path('app_update_post', {'postId': post.id}) }}\" method=\"post\">
        <h2>Edit Post</h2>
        <label for=\"title\">Title:</label>
        <input type=\"text\" id=\"title\" name=\"title\" value=\"{{ post.title }}\" required>
        <label for=\"content\">Content:</label>
        <textarea id=\"content\" name=\"content\" cols=\"30\" rows=\"10\" required>{{ post.content }}</textarea>
        <div class=\"edit-form-buttons\">
            <button type=\"submit\" class=\"btn btn-success\">Save Changes</button>
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"closeEditForm()\">Cancel</button>
        </div>
    </form>

    <script>
        function openEditForm() {
            document.getElementById('edit-post-form').style.display = 'block';
        }

        function closeEditForm() {
            document.getElementById('edit-post-form').style.display = 'none';
        }
    </script>

{% endblock %}", "router/detailPost.html.twig", "/var/www/symfony-session/ex/templates/router/detailPost.html.twig");
    }
}
