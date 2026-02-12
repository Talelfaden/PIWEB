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

/* lesson/_form.html.twig */
class __TwigTemplate_77361b17fccc0edb96196d8826979aa5 extends Template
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

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "lesson/_form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "lesson/_form.html.twig"));

        // line 1
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 1, $this->source); })()), 'form_start', ["attr" => ["enctype" => "multipart/form-data"]]);
        yield "
    <div style=\"display:grid;grid-template-columns:1fr 1fr;gap:var(--space-4);\">
        <div>
            ";
        // line 4
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 4, $this->source); })()), "title", [], "any", false, false, false, 4), 'label');
        yield "
            ";
        // line 5
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 5, $this->source); })()), "title", [], "any", false, false, false, 5), 'widget');
        yield "
            ";
        // line 6
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 6, $this->source); })()), "title", [], "any", false, false, false, 6), 'errors');
        yield "
        </div>
        <div>
            ";
        // line 9
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 9, $this->source); })()), "subject", [], "any", false, false, false, 9), 'label');
        yield "
            ";
        // line 10
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 10, $this->source); })()), "subject", [], "any", false, false, false, 10), 'widget');
        yield "
            ";
        // line 11
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 11, $this->source); })()), "subject", [], "any", false, false, false, 11), 'errors');
        yield "
        </div>
        <div>
            ";
        // line 14
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 14, $this->source); })()), "difficulty", [], "any", false, false, false, 14), 'label');
        yield "
            ";
        // line 15
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 15, $this->source); })()), "difficulty", [], "any", false, false, false, 15), 'widget');
        yield "
            ";
        // line 16
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 16, $this->source); })()), "difficulty", [], "any", false, false, false, 16), 'errors');
        yield "
        </div>
        <div>
            ";
        // line 19
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 19, $this->source); })()), "lessonFile", [], "any", false, false, false, 19), 'label');
        yield "
            
            ";
        // line 22
        yield "            <div class=\"file-upload-wrapper\">
                <div class=\"file-drop-zone\" id=\"fileDropZone\">
                    <svg width=\"48\" height=\"48\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\">
                        <path d=\"M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4\"></path>
                        <polyline points=\"17 8 12 3 7 8\"></polyline>
                        <line x1=\"12\" y1=\"3\" x2=\"12\" y2=\"15\"></line>
                    </svg>
                    <p class=\"drop-text\"><strong>Drag & drop</strong> your file here</p>
                    <p class=\"drop-subtext\">or click to browse</p>
                    <p class=\"drop-hint\">PDF, DOC, DOCX, PPT, PPTX (max 10MB)</p>
                    <div class=\"file-preview\" id=\"filePreview\" style=\"display:none;\">
                        <span class=\"file-icon\">📄</span>
                        <span class=\"file-name\" id=\"fileName\"></span>
                        <button type=\"button\" class=\"file-remove\" id=\"fileRemove\">✕</button>
                    </div>
                </div>
                ";
        // line 38
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 38, $this->source); })()), "lessonFile", [], "any", false, false, false, 38), 'widget', ["attr" => ["style" => "display:none;", "id" => "lessonFileInput"]]);
        yield "
            </div>
            
            ";
        // line 41
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 41, $this->source); })()), "lessonFile", [], "any", false, false, false, 41), 'errors');
        yield "
        </div>
    </div>

    <button class=\"btn\" style=\"margin-top:var(--space-4);\">
        ";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("button_label", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["button_label"]) || array_key_exists("button_label", $context) ? $context["button_label"] : (function () { throw new RuntimeError('Variable "button_label" does not exist.', 46, $this->source); })()), "Save")) : ("Save")), "html", null, true);
        yield "
    </button>
";
        // line 48
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 48, $this->source); })()), 'form_end');
        yield "

<link rel=\"stylesheet\" href=\"";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/file-upload.css"), "html", null, true);
        yield "\">

<script>
    console.log('--- FILE UPLOAD SCRIPT INITIALIZING ---');

    // Prevent default drag behaviors on the entire window using direct property assignment
    // This is often more reliable for overriding browser defaults
    window.ondragover = function(e) { e.preventDefault(); return false; };
    window.ondrop = function(e) { e.preventDefault(); return false; };

    document.addEventListener('DOMContentLoaded', function() {
        const dropZone = document.getElementById('fileDropZone');
        // Try getting by ID first, then by class if not found
        let fileInput = document.getElementById('lessonFileInput');
        if (!fileInput) {
             fileInput = document.querySelector('.file-upload-input');
        }

        const filePreview = document.getElementById('filePreview');
        const fileName = document.getElementById('fileName');
        const fileRemove = document.getElementById('fileRemove');

        if (!dropZone) {
            console.error('Critical Error: Drop zone element (ID: fileDropZone) not found');
            return;
        }
        
        if (!fileInput) {
            console.error('Critical Error: File input element (ID: lessonFileInput or Class: file-upload-input) not found');
            console.log('Available inputs:', document.querySelectorAll('input[type=\"file\"]'));
            return;
        }

        console.log('Drop zone and input found!', dropZone, fileInput);

        // Highlight drop zone
        dropZone.ondragenter = function(e) {
            e.preventDefault();
            this.classList.add('drag-over');
        };

        dropZone.ondragover = function(e) {
            e.preventDefault();
            this.classList.add('drag-over');
            e.dataTransfer.dropEffect = 'copy';
        };

        dropZone.ondragleave = function(e) {
            e.preventDefault();
            this.classList.remove('drag-over');
        };

        // Handle Drop
        dropZone.ondrop = function(e) {
            e.preventDefault();
            this.classList.remove('drag-over');
            
            console.log('File dropped on zone');
            const files = e.dataTransfer.files;
            
            if (files.length > 0) {
                // Set the file to the input
                fileInput.files = files;
                updateFileDisplay(files[0]);
            }
        };

        // Handle Click
        dropZone.onclick = function(e) {
            if (e.target !== fileRemove && !e.target.closest('.file-remove')) {
                fileInput.click();
            }
        };

        // Handle Input Change
        fileInput.onchange = function(e) {
            if (this.files.length > 0) {
                updateFileDisplay(this.files[0]);
            }
        };

        // Update Display
        function updateFileDisplay(file) {
            fileName.textContent = file.name;
            filePreview.style.display = 'flex';
            
            // Hide instructions via class manipulation or direct style
            dropZone.querySelectorAll('.drop-text, .drop-subtext, .drop-hint, svg').forEach(el => {
                el.style.display = 'none';
            });
        }

        // Handle Remove
        if (fileRemove) {
            fileRemove.onclick = function(e) {
                e.preventDefault(); 
                e.stopPropagation();
                
                fileInput.value = '';
                filePreview.style.display = 'none';
                
                dropZone.querySelectorAll('.drop-text, .drop-subtext, .drop-hint, svg').forEach(el => {
                    el.style.display = 'block';
                });
            };
        }
    });
</script>

";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "lesson/_form.html.twig";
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
        return array (  143 => 50,  138 => 48,  133 => 46,  125 => 41,  119 => 38,  101 => 22,  96 => 19,  90 => 16,  86 => 15,  82 => 14,  76 => 11,  72 => 10,  68 => 9,  62 => 6,  58 => 5,  54 => 4,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ form_start(form, {'attr': {'enctype': 'multipart/form-data'}}) }}
    <div style=\"display:grid;grid-template-columns:1fr 1fr;gap:var(--space-4);\">
        <div>
            {{ form_label(form.title) }}
            {{ form_widget(form.title) }}
            {{ form_errors(form.title) }}
        </div>
        <div>
            {{ form_label(form.subject) }}
            {{ form_widget(form.subject) }}
            {{ form_errors(form.subject) }}
        </div>
        <div>
            {{ form_label(form.difficulty) }}
            {{ form_widget(form.difficulty) }}
            {{ form_errors(form.difficulty) }}
        </div>
        <div>
            {{ form_label(form.lessonFile) }}
            
            {# Custom drag-and-drop file upload zone #}
            <div class=\"file-upload-wrapper\">
                <div class=\"file-drop-zone\" id=\"fileDropZone\">
                    <svg width=\"48\" height=\"48\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\">
                        <path d=\"M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4\"></path>
                        <polyline points=\"17 8 12 3 7 8\"></polyline>
                        <line x1=\"12\" y1=\"3\" x2=\"12\" y2=\"15\"></line>
                    </svg>
                    <p class=\"drop-text\"><strong>Drag & drop</strong> your file here</p>
                    <p class=\"drop-subtext\">or click to browse</p>
                    <p class=\"drop-hint\">PDF, DOC, DOCX, PPT, PPTX (max 10MB)</p>
                    <div class=\"file-preview\" id=\"filePreview\" style=\"display:none;\">
                        <span class=\"file-icon\">📄</span>
                        <span class=\"file-name\" id=\"fileName\"></span>
                        <button type=\"button\" class=\"file-remove\" id=\"fileRemove\">✕</button>
                    </div>
                </div>
                {{ form_widget(form.lessonFile, {'attr': {'style': 'display:none;', 'id': 'lessonFileInput'}}) }}
            </div>
            
            {{ form_errors(form.lessonFile) }}
        </div>
    </div>

    <button class=\"btn\" style=\"margin-top:var(--space-4);\">
        {{ button_label|default('Save') }}
    </button>
{{ form_end(form) }}

<link rel=\"stylesheet\" href=\"{{ asset('css/file-upload.css') }}\">

<script>
    console.log('--- FILE UPLOAD SCRIPT INITIALIZING ---');

    // Prevent default drag behaviors on the entire window using direct property assignment
    // This is often more reliable for overriding browser defaults
    window.ondragover = function(e) { e.preventDefault(); return false; };
    window.ondrop = function(e) { e.preventDefault(); return false; };

    document.addEventListener('DOMContentLoaded', function() {
        const dropZone = document.getElementById('fileDropZone');
        // Try getting by ID first, then by class if not found
        let fileInput = document.getElementById('lessonFileInput');
        if (!fileInput) {
             fileInput = document.querySelector('.file-upload-input');
        }

        const filePreview = document.getElementById('filePreview');
        const fileName = document.getElementById('fileName');
        const fileRemove = document.getElementById('fileRemove');

        if (!dropZone) {
            console.error('Critical Error: Drop zone element (ID: fileDropZone) not found');
            return;
        }
        
        if (!fileInput) {
            console.error('Critical Error: File input element (ID: lessonFileInput or Class: file-upload-input) not found');
            console.log('Available inputs:', document.querySelectorAll('input[type=\"file\"]'));
            return;
        }

        console.log('Drop zone and input found!', dropZone, fileInput);

        // Highlight drop zone
        dropZone.ondragenter = function(e) {
            e.preventDefault();
            this.classList.add('drag-over');
        };

        dropZone.ondragover = function(e) {
            e.preventDefault();
            this.classList.add('drag-over');
            e.dataTransfer.dropEffect = 'copy';
        };

        dropZone.ondragleave = function(e) {
            e.preventDefault();
            this.classList.remove('drag-over');
        };

        // Handle Drop
        dropZone.ondrop = function(e) {
            e.preventDefault();
            this.classList.remove('drag-over');
            
            console.log('File dropped on zone');
            const files = e.dataTransfer.files;
            
            if (files.length > 0) {
                // Set the file to the input
                fileInput.files = files;
                updateFileDisplay(files[0]);
            }
        };

        // Handle Click
        dropZone.onclick = function(e) {
            if (e.target !== fileRemove && !e.target.closest('.file-remove')) {
                fileInput.click();
            }
        };

        // Handle Input Change
        fileInput.onchange = function(e) {
            if (this.files.length > 0) {
                updateFileDisplay(this.files[0]);
            }
        };

        // Update Display
        function updateFileDisplay(file) {
            fileName.textContent = file.name;
            filePreview.style.display = 'flex';
            
            // Hide instructions via class manipulation or direct style
            dropZone.querySelectorAll('.drop-text, .drop-subtext, .drop-hint, svg').forEach(el => {
                el.style.display = 'none';
            });
        }

        // Handle Remove
        if (fileRemove) {
            fileRemove.onclick = function(e) {
                e.preventDefault(); 
                e.stopPropagation();
                
                fileInput.value = '';
                filePreview.style.display = 'none';
                
                dropZone.querySelectorAll('.drop-text, .drop-subtext, .drop-hint, svg').forEach(el => {
                    el.style.display = 'block';
                });
            };
        }
    });
</script>

", "lesson/_form.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\lesson\\_form.html.twig");
    }
}
