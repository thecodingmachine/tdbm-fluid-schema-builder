<?php


namespace TheCodingMachine\FluidSchema;


use function explode;
use function implode;
use function strpos;

class Comment
{
    /**
     * @var string
     */
    private $comment;

    public function __construct(string $comment)
    {
        $this->comment = $comment;
    }

    /**
     * @deprecated
     */
    public function removeAnnotation(string $annotation): self
    {
        $annotation = ltrim($annotation, '@');
        $commentLines = explode("\n", $this->comment);
        $newLines = [];

        foreach ($commentLines as $commentLine) {
            if (strpos($commentLine, '@') === 0) {
                $newCommentLine = substr($commentLine, 1);
                $annotationName = strtok($newCommentLine, " \t(\n");
                if ($annotationName === $annotation) {
                    continue;
                }
            }
            $newLines[] = $commentLine;
        }
        $this->comment = implode("\n", $newLines);
        return $this;
    }

    public function removeAttribute(string $attribute): self
    {
        $attribute = trim($attribute, '#[]');
        $commentLines = explode("\n", $this->comment);
        $newLines = [];

        foreach ($commentLines as $commentLine) {
            if (strpos($commentLine, '#[') === 0) {
                $newCommentLine = substr($commentLine, 2);
                $attributeName = strtok($newCommentLine, " \t(\n]");
                if ($attributeName === $attribute) {
                    continue;
                }
            }
            $newLines[] = $commentLine;
        }
        $this->comment = implode("\n", $newLines);
        return $this;
    }

    /**
     * @deprecated
     */
    public function hasAnnotation(string $annotation): bool
    {
        $annotation = ltrim($annotation, '@');
        $commentLines = explode("\n", $this->comment);

        foreach ($commentLines as $commentLine) {
            if (strpos($commentLine, '@') === 0) {
                $newCommentLine = substr($commentLine, 1);
                $annotationName = strtok($newCommentLine, " \t(\n");
                if ($annotationName === $annotation) {
                    return true;
                }
            }
        }
        return false;
    }

    public function hasAttribute(string $attribute): bool
    {
        $attribute = trim($attribute, '#[]');
        $commentLines = explode("\n", $this->comment);

        foreach ($commentLines as $commentLine) {
            if (strpos($commentLine, '#[') === 0) {
                $newCommentLine = substr($commentLine, 2);
                $attributeName = strtok($newCommentLine, " \t(\n]");
                if ($attributeName === $attribute) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * @deprecated
     * @param string $annotation
     * @param mixed $content
     * @param bool $replaceExisting
     * @return Comment
     */
    public function addAnnotation(string $annotation, $content = null, bool $replaceExisting = true, bool $explicitNull = false): self
    {
        if ($replaceExisting === true) {
            $this->removeAnnotation($annotation);
        }
        $annotation = ltrim($annotation, '@');
        if ($explicitNull === true && $content === null) {
            $content = '(null)';
        } else {
            $content = DoctrineAnnotationDumper::exportValues($content);
        }
        $this->comment .= "\n@".$annotation.$content;
        return $this;
    }

    /**
     * @param string $attribute
     * @param mixed $content
     * @param bool $replaceExisting
     * @return Comment
     */
    public function addAttribute(string $attribute, $content = null, bool $replaceExisting = true, bool $explicitNull = false): self
    {
        if ($replaceExisting === true) {
            $this->removeAttribute($attribute);
        }
        $attribute = trim($attribute, '#[]');
        if ($explicitNull === true && $content === null) {
            $content = '(null)';
        } else {
            $content = DoctrineAttributeDumper::exportValues($content);
        }
        $this->comment .= "\n#[".$attribute.$content."]";
        return $this;
    }

    public function getComment(): string
    {
        return $this->comment;
    }
}
