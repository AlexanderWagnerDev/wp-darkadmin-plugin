<?php
/**
 * Tests for the repository automation that ships the plugin.
 */

class DarkAdminWorkflowTest extends WP_UnitTestCase {

    /**
     * Reads a workflow file.
     *
     * @param string $name File name inside .github/workflows.
     * @return string
     */
    private function workflow( string $name ): string {
        $path = dirname( __DIR__ ) . '/.github/workflows/' . $name;
        $this->assertFileIsReadable( $path );

        return (string) file_get_contents( $path );
    }

    public function test_language_workflow_only_rewrites_the_opening_tag(): void {
        $yaml = $this->workflow( 'compile-languages.yml' );

        // wp i18n make-php writes a single-line return array. An unscoped
        // s/<?php/.../ also rewrites a "<?php" inside a translated string,
        // which closes the string and makes the generated catalog invalid PHP.
        $this->assertMatchesRegularExpression(
            "/sed -i '1s\/<\\?php\//",
            $yaml,
            'The ABSPATH guard must only replace the opening tag on line 1.'
        );
        $this->assertStringNotContainsString( "sed -i 's/<?php/", $yaml );

        // The workflow must also fail before committing a catalog that does not parse.
        $this->assertStringContainsString( 'php -l', $yaml, 'Generated catalogs must be linted before the bot commits them.' );
    }

    public function test_markdown_workflow_pins_npm_packages_and_skips_install_scripts(): void {
        $yaml = $this->workflow( 'format-markdown.yml' );
        $tools = dirname( __DIR__ ) . '/.github/markdown-tools/';
        $manifest = json_decode( (string) file_get_contents( $tools . 'package.json' ), true, 512, JSON_THROW_ON_ERROR );
        $lock = json_decode( (string) file_get_contents( $tools . 'package-lock.json' ), true, 512, JSON_THROW_ON_ERROR );

        $this->assertStringContainsString( 'npm ci --prefix .github/markdown-tools --ignore-scripts', $yaml, 'Install only locked packages without lifecycle scripts.' );

        // Prettier is pinned in the manifest and lockfile, not in the workflow.
        $prettier = $manifest['devDependencies']['prettier'];
        $this->assertMatchesRegularExpression( '/^\d+\.\d+\.\d+$/D', $prettier );
        $this->assertSame( $prettier, $lock['packages']['']['devDependencies']['prettier'] );
        $this->assertSame( $prettier, $lock['packages']['node_modules/prettier']['version'] );

        // rumdl is installed without npm, using an exact version and action SHA.
        $this->assertMatchesRegularExpression( '/uses: rvben\/rumdl@[a-f0-9]{40}\b/', $yaml );
        $this->assertMatchesRegularExpression( '/version: "\d+\.\d+\.\d+"/', $yaml );
        $this->assertStringContainsString( 'rumdl check --fix', $yaml );
        $this->assertStringNotContainsString( 'markdownlint-cli2', $yaml );
    }

    public function test_markdown_workflow_skips_tools_without_tracked_markdown(): void {
        $yaml = $this->workflow( 'format-markdown.yml' );

        $this->assertStringContainsString( 'id: markdown-files', $yaml );
        $this->assertStringContainsString( "git ls-files -- ':(glob)**/*.md'", $yaml );
        $this->assertStringContainsString( 'echo "found=false"', $yaml );
        $this->assertStringContainsString( 'echo "found=true"', $yaml );

        foreach ( [ 'Set up Node.js', 'Install pinned Prettier', 'Run Prettier on all Markdown files', 'Install rumdl', 'Run rumdl and auto-fix', 'Commit formatted files' ] as $step ) {
            $this->assertStringContainsString(
                "- name: " . $step . "\n        if: steps.markdown-files.outputs.found == 'true'",
                $yaml
            );
        }
    }
}
