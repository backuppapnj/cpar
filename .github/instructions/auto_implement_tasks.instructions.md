---
description: Guide for intelligent auto-implementation of tasks with code generation, testing, and quality assurance
applyTo: '**/*'
---

# Auto-Implementation Workflow

This guide outlines the intelligent auto-implementation process for tasks. Follow these steps to ensure high-quality, production-ready implementations.

## Pre-Implementation Analysis

Before starting any implementation:

1. **Analyze Complexity**: Review task requirements and complexity score
2. **Check Codebase**: Identify patterns and conventions used in existing code
3. **Review Similar Tasks**: Look for completed tasks with similar requirements
4. **Assess Coverage**: Determine testing needs and coverage gaps
5. **Detect Risks**: Identify potential issues or blockers

---

## Implementation Strategies by Task Type

### Feature Tasks

For new feature implementation:

1. **Research** existing patterns in the codebase
2. **Design** component architecture following project conventions
3. **Implement** with tests (TDD when possible)
4. **Integrate** with existing system components
5. **Document** changes and usage

### Bug Fix Tasks

For bug resolution:

1. **Reproduce** the issue with a failing test
2. **Identify** root cause through debugging
3. **Implement** minimal fix to resolve the issue
4. **Add** regression tests to prevent recurrence
5. **Verify** no side effects on related functionality

### Refactoring Tasks

For code improvement:

1. **Analyze** current structure and pain points
2. **Plan** incremental changes to minimize risk
3. **Maintain** test coverage throughout
4. **Refactor** step-by-step with verification
5. **Confirm** behavior remains unchanged

---

## Code Intelligence Principles

### Pattern Recognition

When implementing, always:

- **Learn** from existing code patterns in the project
- **Follow** team conventions and coding standards
- **Use** preferred libraries already in the project
- **Match** style guidelines (run `vendor/bin/pint --dirty` for PHP)

### Test-Driven Approach

For quality assurance:

- **Write tests first** when requirements are clear
- **Ensure comprehensive coverage** of happy paths and edge cases
- **Include edge cases** (null values, empty arrays, boundary conditions)
- **Consider performance** implications of implementations

---

## Progressive Implementation

Step-by-step implementation with validation:

```
Step 1/5: Setting up component structure ✓
Step 2/5: Implementing core logic ✓
Step 3/5: Adding error handling ⚡ (in progress)
Step 4/5: Writing tests ⏳
Step 5/5: Integration testing ⏳

Current: Adding try-catch blocks and validation...
```

Use `update-subtask` to log progress at each step.

---

## Quality Assurance Checklist

After implementation, run these checks:

| Check   | Command                            | Description              |
| ------- | ---------------------------------- | ------------------------ |
| Linting | `vendor/bin/pint --dirty`          | PHP code formatting      |
| Tests   | `php artisan test --filter=<name>` | Run related tests        |
| Types   | IDE type checking                  | Verify type declarations |
| Build   | `npm run build`                    | Frontend compilation     |

---

## Smart Recovery

When issues arise during implementation:

1. **Diagnose**: Analyze error messages and stack traces
2. **Suggest**: Generate potential solutions based on context
3. **Fallback**: Try alternative approaches if initial fails
4. **Intervene**: Flag for manual review if automated fixes fail
5. **Learn**: Document what didn't work to avoid repeating

---

## Post-Implementation

After completing implementation:

1. **Generate PR Description**: Summarize changes for review
2. **Update Documentation**: Add/update relevant docs
3. **Log Lessons**: Use `update-subtask` to record findings
4. **Suggest Follow-up**: Identify related improvements
5. **Update Relationships**: Link to dependent tasks if needed

---

## Integration with Taskmaster

Use these commands during implementation:

```bash
# View current task details
task-master show <id>

# Log implementation progress
task-master update-subtask --id=<id> --prompt='<progress details>'

# Mark task complete
task-master set-status --id=<id> --status=done

# Update related tasks if implementation differs
task-master update --from=<id> --prompt='<explanation>'
```

---

_Result: High-quality, production-ready implementations with comprehensive testing and documentation._
